@extends('layouts.pelanggan')
@section('title', $barang->nama . ' - Rainbow Roll Snack')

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

    .product-section {
        padding-top: 150px;
        padding-bottom: 70px;
    }

    .product-card {
        background-color: #242424;
        border: 1px solid #333;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-title {
        color: #ffffff;
        font-weight: 700;
    }

    .product-price {
        color: #f5a623;
        font-size: 1.75rem;
        font-weight: 700;
    }

    .form-control-dark,
    .form-select-dark {
        background-color: #1a1a1a;
        border: 1px solid #444;
        color: #f4f4f4;
    }

    .form-control-dark:focus,
    .form-select-dark:focus {
        background-color: #1a1a1a;
        border-color: #f5a623;
        color: #fff;
        box-shadow: 0 0 0 0.2rem rgba(245, 166, 35, 0.25);
    }

    .varian-item {
        background-color: #1e1e1e;
        border: 1px solid #3a3a3a;
        border-radius: 8px;
        padding: 12px 15px;
        transition: border-color 0.2s;
    }

    .varian-item:hover {
        border-color: #f5a623;
    }

    .btn-rainbow {
        background-color: #f5a623;
        border-color: #f5a623;
        color: #1a1a1a;
        font-weight: 700;
    }

    .btn-rainbow:hover {
        background-color: #d98f16;
        border-color: #d98f16;
        color: #fff;
    }

    /* Sembunyikan panah atas-bawah bawaan input number */
    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .qty-input {
        -moz-appearance: textfield;
    }

    .btn-qty {
        background-color: #2c2c2c;
        border: 1px solid #444;
        color: #f5a623;
        font-weight: bold;
        width: 34px;
        padding: 0;
    }

    .btn-qty:hover {
        background-color: #f5a623;
        border-color: #f5a623;
        color: #1a1a1a;
    }
</style>
@endpush

@section('content')
<section class="product-section">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('katalog') }}#menu" class="text-warning text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
            </a>
        </div>

        <div class="product-card shadow-lg">
            <div class="row g-0">
                <!-- Gambar Produk -->
                <div class="col-lg-5 bg-dark d-flex align-items-center justify-content-center p-4">
                    @if($barang->alamat_gambar)
                    <img src="{{ asset('storage/' . $barang->alamat_gambar) }}" alt="{{ $barang->nama }}" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                    @else
                    <img src="{{ asset('template/Flavora/assets/img/restaurant/dessert-6.webp') }}" alt="{{ $barang->nama }}" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                    @endif
                </div>

                <!-- Detail & Form Pesan -->
                <div class="col-lg-7 p-4 p-lg-5">
                    @if($errors->any())
                    <div class="alert alert-danger small">
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <span class="badge bg-success mb-2">{{ $barang->status_po }}</span>
                    <h2 class="product-title mb-2">{{ $barang->nama }}</h2>
                    <div class="product-price mb-3">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</div>
                    <p class="text-light opacity-75 mb-4">{{ $barang->deskripsi }}</p>

                    <hr class="border-secondary mb-4">

                    <form action="{{ route('pelanggan.pesan') }}" method="POST">
                        @csrf

                        <!-- Jumlah Varian Utama -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Jumlah ({{ $barang->nama }})</label>
                                <div class="input-group">
                                    <button type="button" class="btn btn-qty" onclick="ubahQty(this, -1)">-</button>
                                    <input type="number" name="items[{{ $barang->id }}]" class="form-control form-control-dark text-center qty-input" value="{{ old('items.' . $barang->id, 1) }}" min="0" readonly required>
                                    <button type="button" class="btn btn-qty" onclick="ubahQty(this, 1)">+</button>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Tanggal Ambil</label>
                                <input type="date" name="tanggal_ambil" class="form-control form-control-dark" value="{{ old('tanggal_ambil', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <!-- Tambah Varian Lainnya -->
                        @if(isset($varianLain) && $varianLain->count() > 0)
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-warning mb-2">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Varian Lainnya (Opsional)
                            </label>
                            <div class="row g-2">
                                @foreach($varianLain as $v)
                                <div class="col-12">
                                    <div class="varian-item d-flex align-items-center justify-content-between gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($v->alamat_gambar)
                                            <img src="{{ asset('storage/' . $v->alamat_gambar) }}" alt="{{ $v->nama }}" class="rounded" style="width: 55px; height: 55px; object-fit: cover; border: 1px solid #444;">
                                            @else
                                            <img src="{{ asset('template/Flavora/assets/img/restaurant/dessert-6.webp') }}" alt="{{ $v->nama }}" class="rounded" style="width: 55px; height: 55px; object-fit: cover; border: 1px solid #444;">
                                            @endif
                                            <div>
                                                <div class="fw-semibold text-white">{{ $v->nama }}</div>
                                                <small class="text-warning">Rp {{ number_format($v->harga_jual, 0, ',', '.') }}</small>
                                            </div>
                                        </div>
                                        <div class="input-group input-group-sm" style="width: 110px;">
                                            <button type="button" class="btn btn-qty" onclick="ubahQty(this, -1)">-</button>
                                            <input type="number" name="items[{{ $v->id }}]" class="form-control form-control-dark text-center qty-input px-1" value="{{ old('items.' . $v->id, 0) }}" min="0" readonly>
                                            <button type="button" class="btn btn-qty" onclick="ubahQty(this, 1)">+</button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <small class="text-secondary d-block mt-1">*Gunakan tombol + untuk menambahkan varian lainnya.</small>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select form-select-dark" required>
                                <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai (Bayar di Kasir)</option>
                                <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                            <textarea name="catatan" class="form-control form-control-dark" rows="2" placeholder="Contoh: Jangan terlalu manis, ambil jam 14.00">{{ old('catatan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-rainbow w-100 py-2 fs-6">
                            <i class="bi bi-bag-check me-1"></i> Buat Pesanan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function ubahQty(btn, delta) {
        const input = btn.parentElement.querySelector('.qty-input');
        let nilai = parseInt(input.value) || 0;
        nilai += delta;
        if (nilai < 0) nilai = 0;
        input.value = nilai;
    }
</script>
@endpush    