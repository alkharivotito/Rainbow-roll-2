<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ManajerController extends Controller
{
    public function dashboard(Request $request)
    {
        $periode = $request->input('periode', 'semua'); // harian, mingguan, bulanan, tahunan, semua
        $query = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])->latest();

        // Filter periode cepat (FR-015)
        if (!$request->filled('tanggal_mulai') && !$request->filled('tanggal_selesai')) {
            if ($periode === 'harian') {
                $query->whereDate('waktu_tanggal_transaksi', Carbon::today());
            } elseif ($periode === 'mingguan') {
                $query->whereBetween('waktu_tanggal_transaksi', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            } elseif ($periode === 'bulanan') {
                $query->whereMonth('waktu_tanggal_transaksi', Carbon::now()->month)
                      ->whereYear('waktu_tanggal_transaksi', Carbon::now()->year);
            } elseif ($periode === 'tahunan') {
                $query->whereYear('waktu_tanggal_transaksi', Carbon::now()->year);
            }
        }

        // Filter kustom (FR-020)
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('waktu_tanggal_transaksi', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('waktu_tanggal_transaksi', '<=', $request->tanggal_selesai);
        }
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }
        if ($request->filled('status_pesanan')) {
            $query->where('status_pesanan', $request->status_pesanan);
        }

        $transaksiTerbaru = $query->get();
        $transaksiLunas = $transaksiTerbaru->where('status_pembayaran', 'Sudah Dibayar');

        $totalPendapatan = $transaksiLunas->sum('qty_harga');
        $totalTunai      = $transaksiLunas->where('metode_pembayaran', 'Tunai')->sum('qty_harga');
        $totalQris       = $transaksiLunas->where('metode_pembayaran', 'QRIS')->sum('qty_harga');
        $totalTransaksi  = $transaksiTerbaru->count();
        $totalProduk     = Barang::count();
        $totalPelanggan  = User::where('role', 'pelanggan')->count();

        // Hitung Estimasi Laba & Produk Terlaris (FR-015)
        $estimasiLaba = 0;
        $terlarisMap = [];
        $grafikMap = [];

        foreach ($transaksiLunas as $trx) {
            $tgl = Carbon::parse($trx->waktu_tanggal_transaksi)->format('d M');
            $grafikMap[$tgl] = ($grafikMap[$tgl] ?? 0) + $trx->qty_harga;

            foreach ($trx->details as $detail) {
                $barang = $detail->barang;
                if ($barang) {
                    $labaItem = ($barang->harga_jual - $barang->harga_beli) * $detail->qty;
                    $estimasiLaba += $labaItem;

                    $nama = $barang->nama;
                    if (!isset($terlarisMap[$nama])) {
                        $terlarisMap[$nama] = ['nama' => $nama, 'qty' => 0, 'omzet' => 0];
                    }
                    $terlarisMap[$nama]['qty'] += $detail->qty;
                    $terlarisMap[$nama]['omzet'] += $detail->subtotal_harga;
                }
            }
        }

        // Urutkan produk terlaris dari qty terbanyak
        usort($terlarisMap, fn ($a, $b) => $b['qty'] <=> $a['qty']);
        $produkTerlaris = array_slice($terlarisMap, 0, 5);

        $chartLabels = array_keys($grafikMap);
        $chartValues = array_values($grafikMap);

        return view('manager.dashboard', compact(
            'periode',
            'totalPendapatan',
            'totalTunai',
            'totalQris',
            'estimasiLaba',
            'totalTransaksi',
            'totalProduk',
            'totalPelanggan',
            'transaksiTerbaru',
            'produkTerlaris',
            'chartLabels',
            'chartValues'
        ));
    }

    // Helper query filter agar PDF dan Excel sinkron dengan filter
    private function getFilteredTransaksis(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'kasir', 'details.barang'])->latest();

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('waktu_tanggal_transaksi', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('waktu_tanggal_transaksi', '<=', $request->tanggal_selesai);
        }
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }
        if ($request->filled('status_pesanan')) {
            $query->where('status_pesanan', $request->status_pesanan);
        }

        // Default bulan berjalan jika tidak ada filter tanggal
        if (!$request->filled('tanggal_mulai') && !$request->filled('tanggal_selesai')) {
            $bulan = $request->input('bulan', date('m'));
            $tahun = $request->input('tahun', date('Y'));
            $query->whereMonth('waktu_tanggal_transaksi', $bulan)
                  ->whereYear('waktu_tanggal_transaksi', $tahun);
        }

        return $query->get();
    }

    // Export Laporan PDF (FR-016)
    public function exportPdf(Request $request)
    {
        $transaksis = $this->getFilteredTransaksis($request);
        $totalPendapatan = $transaksis->where('status_pembayaran', 'Sudah Dibayar')->sum('qty_harga');
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $pdf = Pdf::loadView('pdf.laporan', compact('transaksis', 'totalPendapatan', 'bulan', 'tahun'));

        return $pdf->download("laporan-penjualan-rainbow-roll-{$tahun}-{$bulan}.pdf");
    }

    // Export Laporan Excel / CSV (FR-016)
    public function exportExcel(Request $request)
    {
        $transaksis = $this->getFilteredTransaksis($request);
        $fileName = 'laporan-penjualan-rainbow-roll-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($transaksis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Transaksi', 'Pelanggan', 'Kasir', 'Tanggal', 'Metode', 'Total Harga', 'Status Pembayaran', 'Status Pesanan']);

            foreach ($transaksis as $trx) {
                fputcsv($file, [
                    $trx->kode_transaksi,
                    $trx->pelanggan->nama ?? '-',
                    $trx->kasir->nama ?? '-',
                    $trx->waktu_tanggal_transaksi,
                    $trx->metode_pembayaran,
                    $trx->qty_harga,
                    $trx->status_pembayaran,
                    $trx->status_pesanan,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // CRUD Produk (Barang)
    public function index()
    {
        $barangs = Barang::latest()->get();

        return view('manager.produk.index', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok'       => 'required|integer|min:0',
            'deskripsi'  => 'required|string',
            'status_po'  => 'required|in:Tersedia,Habis',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('produk', 'public');
        }

        Barang::create([
            'nama'          => $request->nama,
            'harga_beli'    => $request->harga_beli,
            'harga_jual'    => $request->harga_jual,
            'stok'          => $request->stok,
            'alamat_gambar' => $pathGambar,
            'deskripsi'     => $request->deskripsi,
            'status_po'     => $request->stok <= 0 ? 'Habis' : $request->status_po,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama'       => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok'       => 'required|integer|min:0',
            'deskripsi'  => 'required|string',
            'status_po'  => 'required|in:Tersedia,Habis',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'nama'       => $request->nama,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok'       => $request->stok,
            'deskripsi'  => $request->deskripsi,
            'status_po'  => $request->stok <= 0 ? 'Habis' : $request->status_po,
        ];

        if ($request->hasFile('gambar')) {
            if ($barang->alamat_gambar) {
                Storage::disk('public')->delete($barang->alamat_gambar);
            }
            $data['alamat_gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $barang->update($data);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->alamat_gambar) {
            Storage::disk('public')->delete($barang->alamat_gambar);
        }

        $barang->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // Kelola Pengguna (User)
    public function users()
    {
        $users = User::where('role', 'kasir')->latest()->get();

        return view('manager.users.index', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'nomer_telepon' => 'required|string|max:20|unique:users,nomer_telepon',
            'password'      => 'required|string|min:6',
            'role'          => 'required|in:pelanggan,kasir,manager',
        ]);

        User::create([
            'nama'          => $request->nama,
            'nomer_telepon' => $request->nomer_telepon,
            'password'      => Hash::make($request->password),
            'role'          => $request->role,
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // FR-005: Edit & Reset Password Pengguna
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'          => 'required|string|max:255',
            'nomer_telepon' => 'required|string|max:20|unique:users,nomer_telepon,' . $user->id,
            'password'      => 'nullable|string|min:6',
            'role'          => 'required|in:pelanggan,kasir,manager',
        ]);

        $data = [
            'nama'          => $request->nama,
            'nomer_telepon' => $request->nomer_telepon,
            'role'          => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}