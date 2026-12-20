<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'details.barang']);

        // Default tampilkan tanggal hari ini jika tidak ada parameter filter tanggal
        $tanggal = $request->has('tanggal') ? $request->tanggal : now()->toDateString();

        if (!empty($tanggal)) {
            // Filter berdasarkan tanggal ambil (atau ganti ke waktu_tanggal_transaksi jika ingin berdasarkan tgl pesan)
            $query->whereDate('tanggal_ambil', $tanggal);
        }

        // Filter Status (yang sudah ada sebelumnya)
        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        $transaksis = $query->latest()->get();

        return view('kasir.pesanan.index', compact('transaksis', 'tanggal'));
    }

    public function create()
    {
        // Tampilkan semua produk agar produk yang habis tetap terlihat dengan label HABIS
        $barangs = Barang::orderBy('nama')->get();
        $pelanggans = User::where('role', 'pelanggan')->orderBy('nama')->get();

        return view('kasir.pesanan.create', compact('barangs', 'pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan'    => 'required|string|max:255',
            'metode_pembayaran' => 'required|in:Tunai,QRIS',
            'barang_id'         => 'required|array|min:1',
            'barang_id.*'       => 'exists:barangs,id',
            'qty'               => 'required|array|min:1',
            'qty.*'             => 'integer|min:1',
            'catatan'           => 'nullable|string|max:500',
        ]);

        // Cari pelanggan berdasarkan nama; jika belum ada, buat otomatis sebagai pelanggan walk-in
        $namaPelanggan = trim($request->nama_pelanggan);
        $pelanggan = User::where('role', 'pelanggan')
            ->where('nama', $namaPelanggan)
            ->first();

        if (!$pelanggan) {
            $pelanggan = User::create([
                'nama'          => $namaPelanggan,
                'nomer_telepon' => 'WALKIN-' . time() . rand(10, 99),
                'password'      => Hash::make(Str::random(12)),
                'role'          => 'pelanggan',
            ]);
        }

        // Hitung total dari harga di database + cek stok
        $total = 0;
        $items = [];
        foreach ($request->barang_id as $i => $barangId) {
            $barang = Barang::findOrFail($barangId);
            $qty = (int) ($request->qty[$i] ?? 1);

            if ($barang->stok < $qty) {
                return back()->withErrors([
                    'stok' => "Stok {$barang->nama} tidak mencukupi (tersisa {$barang->stok}).",
                ])->withInput();
            }

            $subtotal = $barang->harga_jual * $qty;
            $total += $subtotal;

            $items[] = [
                'id_barang'      => $barang->id,
                'qty'            => $qty,
                'subtotal_harga' => $subtotal,
            ];
        }

        $isQris = $request->metode_pembayaran === 'QRIS';
        $nominal = $isQris ? $total : (int) $request->input('nominal', 0);

        if (!$isQris && $nominal < $total) {
            return back()->withErrors([
                'nominal' => 'Nominal uang tunai kurang dari total tagihan (Rp ' . number_format($total, 0, ',', '.') . ')!',
            ])->withInput();
        }

        $kembalian = $isQris ? 0 : ($nominal - $total);

        $transaksi = DB::transaction(function () use ($request, $pelanggan, $total, $nominal, $kembalian, $items) {
            $kode = 'TRX-' . date('ymd') . '-' . strtoupper(Str::random(4));

            $trx = Transaksi::create([
                'kode_transaksi'          => $kode,
                'id_pelanggan'            => $pelanggan->id,
                'id_kasir'                => Auth::id(),
                'waktu_tanggal_transaksi' => now(),
                'tanggal_ambil'           => date('Y-m-d'),
                'qty_harga'               => $total,
                'nominal'                 => $nominal,
                'kembalian'               => $kembalian,
                'metode_pembayaran'       => $request->metode_pembayaran,
                'status_pembayaran'       => 'Sudah Dibayar',
                'status_pesanan'          => 'Diproses',
                'catatan'                 => $request->catatan,
            ]);

            foreach ($items as $item) {
                $trx->details()->create($item);

                // Kurangi stok produk
                $barang = Barang::find($item['id_barang']);
                if ($barang) {
                    $barang->decrement('stok', $item['qty']);

                    if ($barang->fresh()->stok <= 0) {
                        $barang->update(['status_po' => 'Habis']);
                    }
                }
            }

            return $trx;
        });

        return redirect()->route('kasir.pesanan.show', $transaksi->id)
            ->with('success', 'Pesanan langsung ' . $transaksi->kode_transaksi . ' berhasil dibuat!');
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])->findOrFail($id);

        return view('kasir.pesanan.show', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $isQris = strtoupper($transaksi->metode_pembayaran) === 'QRIS';

        $rules = [
            'status_pembayaran' => 'required|in:Belum Dibayar,Sudah Dibayar',
            'status_pesanan'    => 'required|in:Menunggu,Diproses,Siap Diambil,Selesai,Dibatalkan',
        ];

        if (!$isQris) {
            $rules['nominal'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        if ($isQris) {
            $nominal   = $transaksi->qty_harga;
            $kembalian = 0;
        } else {
            if ($request->status_pembayaran === 'Sudah Dibayar' && $request->nominal < $transaksi->qty_harga) {
                return back()->withErrors([
                    'nominal' => 'Nominal uang tunai kurang dari total tagihan!',
                ])->withInput();
            }
            $nominal   = $request->nominal;
            $kembalian = max(0, $nominal - $transaksi->qty_harga);
        }

        $transaksi->update([
            'id_kasir'          => Auth::id(),
            'nominal'           => $nominal,
            'kembalian'         => $kembalian,
            'status_pembayaran' => $request->status_pembayaran,
            'status_pesanan'    => $request->status_pesanan,
        ]);

        return redirect()->route('kasir.pesanan.index')
            ->with('success', 'Pesanan ' . $transaksi->kode_transaksi . ' berhasil diperbarui!');
    }

    public function bayarTunai(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'nominal' => 'required|numeric|min:' . $transaksi->qty_harga,
        ], [
            'nominal.min' => 'Nominal uang tunai kurang dari total tagihan!',
        ]);

        $kembalian = $request->nominal - $transaksi->qty_harga;

        $transaksi->update([
            'id_kasir'          => Auth::id(),
            'nominal'           => $request->nominal,
            'kembalian'         => $kembalian,
            'status_pembayaran' => 'Sudah Dibayar',
            'status_pesanan'    => 'Diproses',
        ]);

        return back()->with('success', 'Pembayaran tunai berhasil! Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:Menunggu,Diproses,Siap Diambil,Selesai,Dibatalkan',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'id_kasir'       => Auth::id(),
            'status_pesanan' => $request->status_pesanan,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
