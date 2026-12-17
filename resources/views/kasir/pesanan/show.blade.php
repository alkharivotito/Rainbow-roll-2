@extends('layouts.admin')
@section('title', 'Proses Pesanan ' . $transaksi->kode_transaksi . ' - Kasir')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-white font-weight-bold">Proses Pesanan: {{ $transaksi->kode_transaksi }}</h1>
    <div class="mt-2 mt-sm-0 d-flex flex-wrap">
        <a href="{{ route('kasir.pesanan.index') }}" class="btn btn-sm btn-outline-light mr-2 mb-1">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
        <button type="button" class="btn btn-sm btn-info mr-2 mb-1" onclick="downloadStrukGambar()">
            <i class="fas fa-image mr-1"></i> Download Gambar (PNG)
        </button>
        <a href="{{ route('transaksi.struk', $transaksi->id) }}" target="_blank" class="btn btn-sm btn-rainbow mb-1">
            <i class="fas fa-print mr-1"></i> Cetak Struk (PDF)
        </a>
    </div>
</div>

<div class="row">
    <!-- Rincian Item -->
    <div class="col-lg-7 mb-4">
        <div class="card card-dark shadow h-100" id="areaStruk">
            <div class="card-header">
                <i class="fas fa-box-open mr-2"></i> Rincian Produk
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-6 mb-2">
                        <small class="text-secondary d-block">Pelanggan</small>
                        <strong class="text-white">{{ $transaksi->pelanggan->nama ?? '-' }}</strong>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <small class="text-secondary d-block">Tanggal Ambil</small>
                        <strong class="text-white">{{ $transaksi->tanggal_ambil }}</strong>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <small class="text-secondary d-block">Metode Pembayaran</small>
                        <strong class="text-warning">{{ $transaksi->metode_pembayaran }}</strong>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <small class="text-secondary d-block">Catatan</small>
                        <strong class="text-white">{{ $transaksi->catatan ?: '-' }}</strong>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead>
                            <tr>
                                <th>Varian Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->details as $detail)
                            <tr>
                                <td>{{ $detail->barang->nama ?? 'Produk tidak tersedia' }}</td>
                                <td class="text-center">{{ $detail->qty }}</td>
                                <td class="text-right">Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right text-white">Total Tagihan</th>
                                <th class="text-right text-warning h5 font-weight-bold mb-0">
                                    Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pembayaran & Update Status -->
    <div class="col-lg-5 mb-4">
        <div class="card card-dark shadow h-100">
            <div class="card-header">
                <i class="fas fa-cash-register mr-2"></i> Pembayaran & Status
            </div>
            <div class="card-body">
                <form action="{{ route('kasir.pesanan.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Total Tagihan</label>
                        <input type="text" class="form-control form-control-dark text-warning font-weight-bold" value="Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}" readonly>
                        <input type="hidden" id="totalTagihan" value="{{ $transaksi->qty_harga }}">
                    </div>

                    @if(strtoupper($transaksi->metode_pembayaran) === 'QRIS')
                        <input type="hidden" name="nominal" value="{{ $transaksi->qty_harga }}">
                        <div class="alert small mb-3" style="background-color: #161616; border: 1px solid #f5a623; color: #f5a623;">
                            <i class="fas fa-qrcode mr-1"></i> Pembayaran via <strong>QRIS</strong> &mdash; nominal otomatis pas sesuai total tagihan. Anda cukup memperbarui status di bawah ini.
                        </div>
                    @else
                        <div class="form-group">
                            <label class="text-light small font-weight-bold">Nominal Uang Dibayar (Rp)</label>
                            <input type="number" name="nominal" id="nominalBayar" class="form-control form-control-dark" value="{{ old('nominal', $transaksi->nominal ?: $transaksi->qty_harga) }}" min="0" required>
                        </div>

                        <div class="form-group">
                            <label class="text-light small font-weight-bold">Kembalian (Rp)</label>
                            <input type="text" id="kembalianDisplay" class="form-control form-control-dark font-weight-bold" value="Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}" readonly>
                        </div>
                    @endif

                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-control form-control-dark" required>
                            <option value="Belum Dibayar" {{ $transaksi->status_pembayaran == 'Belum Dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="Sudah Dibayar" {{ ($transaksi->status_pembayaran == 'Sudah Dibayar' || $transaksi->status_pembayaran == 'Lunas') ? 'selected' : '' }}>Sudah Dibayar</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Status Pesanan</label>
                        <select name="status_pesanan" class="form-control form-control-dark" required>
                            @foreach(['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'] as $st)
                                <option value="{{ $st }}" {{ $transaksi->status_pesanan == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-rainbow btn-block py-2 mt-4">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
    const total = parseInt(document.getElementById('totalTagihan').value) || 0;
    const nominalInput = document.getElementById('nominalBayar');
    const kembalianDisplay = document.getElementById('kembalianDisplay');

    if (nominalInput && kembalianDisplay) {
        function hitungKembalian() {
            const nominal = parseInt(nominalInput.value) || 0;
            const kembalian = Math.max(0, nominal - total);
            kembalianDisplay.value = 'Rp ' + kembalian.toLocaleString('id-ID');
        }

        nominalInput.addEventListener('input', hitungKembalian);
        hitungKembalian();
    }

    function downloadStrukGambar() {
        const area = document.getElementById('areaStruk');
        if (!area) return;
        html2canvas(area, { scale: 2, backgroundColor: '#1f1f1f' }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'struk-{{ $transaksi->kode_transaksi }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    }
</script>
@endpush