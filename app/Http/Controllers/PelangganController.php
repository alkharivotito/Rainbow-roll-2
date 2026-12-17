<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function katalog()
    {
        $barangs = Barang::orderBy('nama')->get();

        return view('pelanggan.katalog', compact('barangs'));
    }

    public function detailProduk($id)
    {
        $barang = Barang::findOrFail($id);
        $varianLain = Barang::where('status_po', 'Tersedia')
            ->where('stok', '>', 0)
            ->where('id', '!=', $id)
            ->get();

        return view('pelanggan.produk', compact('barang', 'varianLain'));
    }

    public function buatPesanan(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*' => 'nullable|integer|min:0',
            'metode_pembayaran' => 'required|in:Tunai,QRIS',
            'tanggal_ambil' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string|max:500',
        ]);

        // Ambil hanya varian yang qty > 0
        $selectedItems = array_filter($request->items, function ($qty) {
            return (int) $qty > 0;
        });

        if (empty($selectedItems)) {
            return back()
                ->withErrors(['items' => 'Pilih minimal 1 varian dengan jumlah lebih dari 0.'])
                ->withInput();
        }

        // Validasi stok terlebih dahulu
        $totalHarga = 0;
        $details = [];

        foreach ($selectedItems as $idBarang => $qty) {
            $barang = Barang::findOrFail($idBarang);
            $qtyInt = (int) $qty;

            if ($barang->stok <= 0 || $barang->status_po === 'Habis') {
                return back()
                    ->withErrors(['items' => "Stok {$barang->nama} sudah habis."])
                    ->withInput();
            }

            if ($barang->stok < $qtyInt) {
                return back()
                    ->withErrors(['items' => "Stok {$barang->nama} tidak mencukupi. Sisa stok: {$barang->stok}."])
                    ->withInput();
            }

            $subtotal = $barang->harga_jual * $qtyInt;
            $totalHarga += $subtotal;

            $details[] = [
                'barang' => $barang,
                'id_barang' => $barang->id,
                'qty' => $qtyInt,
                'subtotal_harga' => $subtotal,
            ];
        }

        $kodeTransaksi = 'TRX-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));

        $transaksi = DB::transaction(function () use ($request, $kodeTransaksi, $totalHarga, $details) {
            $isQris = strtoupper($request->metode_pembayaran) === 'QRIS';

            $trx = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'id_pelanggan' => Auth::id(),
                'metode_pembayaran' => $request->metode_pembayaran,
                'waktu_tanggal_transaksi' => now(),
                'tanggal_ambil' => $request->tanggal_ambil,
                'catatan' => $request->catatan,
                'qty_harga' => $totalHarga,
                'nominal' => $isQris ? $totalHarga : 0,
                'kembalian' => 0,
                'status_pembayaran' => $isQris ? 'Sudah Dibayar' : 'Belum Dibayar',
                'status_pesanan' => 'Menunggu',
            ]);

            foreach ($details as $detail) {
                DetailTransaksi::create([
                    'id_transaksi' => $trx->id,
                    'id_barang' => $detail['id_barang'],
                    'qty' => $detail['qty'],
                    'subtotal_harga' => $detail['subtotal_harga'],
                ]);

                // Kurangi stok otomatis & ubah status ke Habis jika stok mencapai 0
                $barang = $detail['barang'];
                $barang->decrement('stok', $detail['qty']);
                $barang->refresh();

                if ($barang->stok <= 0) {
                    $barang->update([
                        'stok' => 0,
                        'status_po' => 'Habis',
                    ]);
                }
            }

            return $trx;
        });

        return redirect()->route('pelanggan.pesanan.detail', $transaksi->id)
            ->with('success', 'Pesanan berhasil dibuat dengan kode ' . $kodeTransaksi);
    }

    public function pesananSaya()
    {
        $transaksis = Transaksi::with('details.barang')
            ->where('id_pelanggan', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('transaksis'));
    }

    public function detailPesanan($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])
            ->where('id_pelanggan', Auth::id())
            ->findOrFail($id);

        return view('pelanggan.pesanan_detail', compact('transaksi'));
    }

    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])->findOrFail($id);

        // Pastikan pelanggan hanya bisa mencetak struk miliknya sendiri
        if (Auth::user()->role === 'pelanggan' && $transaksi->id_pelanggan !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $pdf = Pdf::loadView('pdf.struk', compact('transaksi'));

        return $pdf->stream('struk-' . $transaksi->kode_transaksi . '.pdf');
    }
}