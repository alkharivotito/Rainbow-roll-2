@extends('layouts.pelanggan')
@section('title', 'Detail Pesanan ' . $transaksi->kode_transaksi . ' - Rainbow Roll Snack')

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

    .detail-section {
        padding-top: 150px;
        padding-bottom: 80px;
        min-height: 75vh;
    }

    .detail-card {
        background-color: #242424;
        border: 1px solid #333;
        border-radius: 12px;
        overflow: hidden;
    }

    .detail-header {
        background-color: #1e1e1e;
        border-bottom: 1px solid #333;
        padding: 20px 24px;
    }

    .detail-body {
        padding: 24px;
    }

    .info-label {
        color: #9e9e9e;
        font-size: 0.875rem;
        margin-bottom: 2px;
    }

    .info-value {
        color: #ffffff;
        font-weight: 600;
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
        padding: 12px 16px;
    }

    .table-dark-custom tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #333;
        background-color: #242424;
        color: #f4f4f4;
    }

    .table-dark-custom tfoot td {
        padding: 14px 16px;
        background-color: #1e1e1e;
        border-top: 2px solid #383838;
        font-weight: 700;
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

    .qris-box {
        background-color: #1e1e1e;
        border: 1px solid #f5a623;
        border-radius: 12px;
    }
</style>
@endpush

@section('content')
<section class="detail-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <a href="{{ route('pelanggan.pesanan') }}" class="text-warning text-decoration-none fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan Saya
            </a>
            <a href="{{ route('transaksi.struk', $transaksi->id) }}" target="_blank" class="btn btn-rainbow px-4">
                <i class="bi bi-printer me-1"></i> Cetak Struk (PDF)
            </a>
        </div>

        <div class="detail-card shadow-lg">
            <div class="detail-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-secondary d-block">Detail Pesanan</small>
                    <h4 class="fw-bold text-white mb-0">{{ $transaksi->kode_transaksi }}</h4>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if($transaksi->status_pembayaran === 'Sudah Dibayar' || $transaksi->status_pembayaran === 'Lunas')
                        <span class="badge bg-success px-3 py-2">{{ $transaksi->status_pembayaran }}</span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2">{{ $transaksi->status_pembayaran }}</span>
                    @endif

                    @if($transaksi->status_pesanan === 'Selesai')
                        <span class="badge bg-success px-3 py-2">{{ $transaksi->status_pesanan }}</span>
                    @elseif($transaksi->status_pesanan === 'Diproses')
                        <span class="badge bg-primary px-3 py-2">{{ $transaksi->status_pesanan }}</span>
                    @elseif($transaksi->status_pesanan === 'Dibatalkan')
                        <span class="badge bg-danger px-3 py-2">{{ $transaksi->status_pesanan }}</span>
                    @else
                        <span class="badge bg-info text-dark px-3 py-2">{{ $transaksi->status_pesanan }}</span>
                    @endif
                </div>
            </div>

            <div class="detail-body">
                <!-- Informasi Pesanan -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="info-label">Metode Pembayaran</div>
                        <div class="info-value">{{ $transaksi->metode_pembayaran }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-label">Tanggal Ambil</div>
                        <div class="info-value">{{ $transaksi->tanggal_ambil }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-label">Catatan</div>
                        <div class="info-value">{{ $transaksi->catatan ?: '-' }}</div>
                    </div>
                </div>

                <!-- Tabel Item Pesanan -->
                <div class="table-responsive rounded border border-secondary border-opacity-25">
                    <table class="table table-dark-custom align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center" style="width: 120px;">Qty</th>
                                <th class="text-end" style="width: 180px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->details as $detail)
                            <tr>
                                <td>
                                    <span class="fw-semibold text-white">{{ $detail->barang->nama ?? 'Produk tidak tersedia' }}</span>
                                </td>
                                <td class="text-center">{{ $detail->qty }}</td>
                                <td class="text-end">Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="text-end text-white">Total Tagihan</td>
                                <td class="text-end text-warning fs-5">
                                    Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Box QR Code QRIS (Muncul otomatis jika metode QRIS & Belum Dibayar) -->
                @if(strtoupper($transaksi->metode_pembayaran) === 'QRIS' && $transaksi->status_pembayaran === 'Belum Dibayar')
                    <div class="qris-box mt-4 p-4 text-center">
                        <h6 class="text-warning fw-bold mb-2">
                            <i class="bi bi-qr-code-scan me-1"></i> Selesaikan Pembayaran QRIS
                        </h6>
                        <p class="text-secondary small mb-3">
                            Total yang harus dibayar:
                            <strong class="text-warning fs-6">Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}</strong>
                        </p>
                        <div class="bg-white p-2 rounded d-inline-block mb-3">
                            <img src="{{ asset('image/qrcode.png') }}" alt="QRIS Rainbow Roll Snack" class="img-fluid" style="max-width: 220px;">
                        </div>
                        <p class="text-secondary small mb-0">
                            Setelah melakukan pembayaran, silakan tunggu konfirmasi dari kasir.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection