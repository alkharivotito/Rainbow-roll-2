@extends('layouts.admin')
@section('title', 'Daftar Pesanan - Kasir')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-white font-weight-bold">Daftar Pesanan Masuk</h1>
</div>

<div class="card card-dark shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-warning">
            <i class="fas fa-filter mr-2"></i> Filter Status
        </h6>
        <form method="GET" action="{{ route('kasir.pesanan.index') }}" class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
            <!-- Filter Tanggal -->
            <div class="d-flex align-items-center">
                <label class="text-warning small font-weight-bold mb-0 mr-2">
                    <i class="fas fa-calendar-day mr-1"></i> Tanggal
                </label>
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}"
                    class="form-control form-control-sm form-control-dark"
                    onchange="this.form.submit()">
            </div>

            <!-- Filter Status -->
            <select name="status" class="form-control form-control-sm form-control-dark" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'] as $st)
                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <!-- Tombol Pintas -->
            <a href="{{ route('kasir.pesanan.index') }}" class="btn btn-sm btn-warning font-weight-bold">
                Hari Ini
            </a>
            <a href="{{ route('kasir.pesanan.index', ['tanggal' => '']) }}" class="btn btn-sm btn-outline-light">
                Semua Tanggal
            </a>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tgl Ambil</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                    <tr>
                        <td class="font-weight-bold text-white">{{ $trx->kode_transaksi }}</td>
                        <td>{{ $trx->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $trx->tanggal_ambil }}</td>
                        <td class="text-warning font-weight-bold">
                            Rp {{ number_format($trx->qty_harga, 0, ',', '.') }}
                        </td>
                        <td>{{ $trx->metode_pembayaran }}</td>
                        <td>
                            @if($trx->status_pembayaran == 'Sudah Dibayar' || $trx->status_pembayaran == 'Lunas')
                            <span class="badge badge-success px-2 py-1">{{ $trx->status_pembayaran }}</span>
                            @else
                            <span class="badge badge-warning text-dark px-2 py-1">{{ $trx->status_pembayaran }}</span>
                            @endif
                        </td>
                        <td>
                            @if($trx->status_pesanan == 'Selesai')
                            <span class="badge badge-success px-2 py-1">{{ $trx->status_pesanan }}</span>
                            @elseif($trx->status_pesanan == 'Diproses')
                            <span class="badge badge-primary px-2 py-1">{{ $trx->status_pesanan }}</span>
                            @elseif($trx->status_pesanan == 'Dibatalkan')
                            <span class="badge badge-danger px-2 py-1">{{ $trx->status_pesanan }}</span>
                            @else
                            <span class="badge badge-info text-dark px-2 py-1">{{ $trx->status_pesanan }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('kasir.pesanan.show', $trx->id) }}" class="btn btn-sm btn-rainbow mr-1">
                                Proses
                            </a>
                            <a href="{{ route('transaksi.struk', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline-light" title="Cetak Struk">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-secondary">Belum ada pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection