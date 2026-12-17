@extends('layouts.pelanggan')
@section('title', 'Pesanan Saya - Rainbow Roll Snack')

@push('styles')
<style>
    #header {
        background-color: #181818 !important;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
    }

    body {
        background-color: #1a1a1a;
        color: #f4f4f4;
    }

    .orders-section {
        padding-top: 150px;
        padding-bottom: 80px;
        min-height: 75vh;
    }

    .orders-card {
        background-color: #242424;
        border: 1px solid #333;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-dark-custom {
        color: #f4f4f4;
        margin-bottom: 0;
        border-color: #383838;
    }

    .table-dark-custom thead th {
        background-color: #1e1e1e;
        color: #f5a623;
        font-weight: 600;
        border-bottom: 2px solid #383838;
        padding: 14px 16px;
        white-space: nowrap;
    }

    .table-dark-custom tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #333;
        background-color: #242424;
        color: #f4f4f4;
    }

    .table-dark-custom tbody tr:hover td {
        background-color: #2c2c2c;
    }

    .btn-rainbow {
        background-color: #f5a623;
        border-color: #f5a623;
        color: #1a1a1a;
        font-weight: 600;
    }

    .btn-rainbow:hover {
        background-color: #d98f16;
        border-color: #d98f16;
        color: #fff;
    }

    .btn-outline-rainbow {
        border: 1px solid #f5a623;
        color: #f5a623;
        font-weight: 600;
    }

    .btn-outline-rainbow:hover {
        background-color: #f5a623;
        color: #1a1a1a;
    }
</style>
@endpush

@section('content')
<section class="orders-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold text-white mb-1">Pesanan Saya</h2>
                <p class="text-secondary mb-0">Riwayat dan status Pre-Order Rainbow Roll Snack Anda</p>
            </div>
            <a href="{{ route('katalog') }}#menu" class="btn btn-rainbow px-4">
                <i class="bi bi-plus-lg me-1"></i> Pesan Lagi
            </a>
        </div>

        <div class="orders-card shadow-lg">
            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal Pesan</th>
                            <th>Tanggal Ambil</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $trx)
                        <tr>
                            <td>
                                <span class="fw-bold text-white">{{ $trx->kode_transaksi }}</span>
                            </td>
                            <td class="text-light opacity-75">
                                {{ $trx->waktu_tanggal_transaksi }}
                            </td>
                            <td class="text-light opacity-75">
                                {{ $trx->tanggal_ambil }}
                            </td>
                            <td>
                                <span class="fw-bold text-warning">
                                    Rp {{ number_format($trx->qty_harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                @if($trx->status_pembayaran === 'Sudah Dibayar' || $trx->status_pembayaran === 'Lunas')
                                    <span class="badge bg-success">{{ $trx->status_pembayaran }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $trx->status_pembayaran }}</span>
                                @endif
                            </td>
                            <td>
                                @if($trx->status_pesanan === 'Selesai')
                                    <span class="badge bg-success">{{ $trx->status_pesanan }}</span>
                                @elseif($trx->status_pesanan === 'Diproses')
                                    <span class="badge bg-primary">{{ $trx->status_pesanan }}</span>
                                @elseif($trx->status_pesanan === 'Dibatalkan')
                                    <span class="badge bg-danger">{{ $trx->status_pesanan }}</span>
                                @else
                                    <span class="badge bg-info text-dark">{{ $trx->status_pesanan }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('pelanggan.pesanan.detail', $trx->id) }}" class="btn btn-sm btn-outline-rainbow">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                    <a href="{{ route('transaksi.struk', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline-light" title="Cetak Struk">
                                        <i class="bi bi-printer"></i> Struk
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-bag-x fs-1 text-secondary d-block mb-2"></i>
                                <p class="text-secondary mb-3">Anda belum memiliki pesanan saat ini.</p>
                                <a href="{{ route('katalog') }}#menu" class="btn btn-rainbow btn-sm px-4">
                                    Lihat Menu
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection