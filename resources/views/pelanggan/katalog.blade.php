@extends('layouts.pelanggan')
@section('title', 'Rainbow Roll Snack - Pre-Order Online')

@push('styles')
<style>
    .hero-slide-1 {
        background-image: url("{{ asset('image/toko-bg.jpeg') }}");
    }

    .hero-slide-2 {
        background-image: url("{{ asset('image/toko-bg-2.jpeg') }}");
    }
</style>
@endpush

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section dark-background">
    <div class="container-fluid p-0">
        <div id="hero-hero-carousel" class="hero-carousel carousel carousel-fade slide" data-bs-ride="carousel" data-bs-interval="5500">
            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="hero-slide hero-slide-1">
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-6 col-lg-7 col-md-9">
                                    <div class="hero-content">
                                        <span class="hero-tag" data-aos="fade-down" data-aos-delay="100">Fresh Made Everyday</span>
                                        <h1 data-aos="fade-up" data-aos-delay="200">Nikmati Kelezatan<br><em>Rainbow Roll</em> Snack</h1>
                                        <p data-aos="fade-up" data-aos-delay="300">Camilan gulung warna-warni renyah dengan berbagai varian rasa favorit. Pesan sekarang dengan sistem Pre-Order (PO) mudah dan cepat.</p>
                                        <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                                            <a href="#menu" class="btn-book">Lihat Menu</a>
                                            @guest
                                            <a href="{{ route('login') }}" class="btn-menu">Login untuk Pesan <i class="bi bi-arrow-right"></i></a>
                                            @endguest
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="hero-slide hero-slide-2">
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-6 col-lg-7 col-md-9">
                                    <div class="hero-content">
                                        <span class="hero-tag" data-aos="fade-down" data-aos-delay="100">Berbagai Varian Rasa</span>
                                        <h1 data-aos="fade-up" data-aos-delay="200">Dibuat Segar<br><em>Sesuai</em> Pesanan</h1>
                                        <p data-aos="fade-up" data-aos-delay="300">Pilih rasa favorit Anda mulai dari Original, Cokelat, Keju, hingga Strawberry dengan bahan berkualitas.</p>
                                        <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                                            <a href="#menu" class="btn-book">Pesan Sekarang</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <button class="carousel-control-prev hero-prev" type="button" data-bs-target="#hero-hero-carousel" data-bs-slide="prev">
                <i class="bi bi-chevron-left"></i>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next hero-next" type="button" data-bs-target="#hero-hero-carousel" data-bs-slide="next">
                <i class="bi bi-chevron-right"></i>
                <span class="visually-hidden">Next</span>
            </button>
            <div class="hero-indicators carousel-indicators"></div>
        </div>
    </div>

    <!-- Hero Info Bar -->
    <div class="container">
        <div class="hero-info-bar">
            <div class="container-fluid p-0">
                <div class="row g-0">
                    <div class="col-md-4">
                        <div class="info-bar-item">
                            <i class="bi bi-clock-fill"></i>
                            <div class="info-bar-text">
                                <span>Jam Operasional</span>
                                <strong>Senin – Minggu: 09:00 – 21:00</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-bar-item">
                            <i class="bi bi-telephone-fill"></i>
                            <div class="info-bar-text">
                                <span>Pemesanan</span>
                                <strong>+62 812-3456-7890</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-bar-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div class="info-bar-text">
                                <span>Sistem Order</span>
                                <strong>Pre-Order (Ambil di Toko)</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!-- /Hero Section -->

<!-- Menu Section (Dinamis dari Database) -->
<section id="menu" class="menu section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Menu</h2>
        <p>Pilih varian Rainbow Roll Snack favorit Anda dan pesan langsung secara online</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <!-- Kotak Pencarian Produk (FR-022) -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-warning">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchMenu" class="form-control bg-dark text-white border-secondary"
                           placeholder="Cari varian Rainbow Roll (contoh: Cokelat, Keju)...">
                </div>
                <div id="pesanKosongSearch" class="text-center text-muted small mt-2 d-none">
                    Produk tidak ditemukan. Coba kata kunci lain.
                </div>
            </div>
        </div>

        <div class="row gy-4">
            @forelse($barangs as $barang)
            @php
                $isHabis = ($barang->stok <= 0 || $barang->status_po === 'Habis');
            @endphp
            <div class="col-lg-6 produk-item {{ $loop->index >= 6 ? 'menu-extra d-none' : '' }}"
                 data-nama="{{ strtolower($barang->nama . ' ' . $barang->deskripsi) }}">
                <div class="dish-row">
                    <div class="dish-thumb position-relative overflow-hidden">
                        @if($barang->alamat_gambar)
                        <img src="{{ asset('storage/' . $barang->alamat_gambar) }}"
                            alt="{{ $barang->nama }}"
                            class="img-fluid {{ $isHabis ? 'opacity-25' : '' }}"
                            @if($isHabis) style="filter: brightness(35%);" @endif>
                        @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center"
                            style="min-height: 110px; background-color: #2a2a2a;">
                            <i class="bi bi-egg-fried fs-2 text-secondary" @if($isHabis) style="opacity: 0.25;" @endif></i>
                        </div>
                        @endif

                        @if($isHabis)
                        <div class="position-absolute d-flex align-items-center justify-content-center"
                            style="inset: 0; background: rgba(0, 0, 0, 0.35);">
                            <div class="d-flex align-items-center justify-content-center fw-bold text-white"
                                style="width: 70px; height: 70px; border-radius: 50%; border: 2px solid #f5a623; background: rgba(26, 26, 26, 0.85); letter-spacing: 1px; font-size: 0.75rem;">
                                HABIS
                            </div>
                        </div>
                        @else
                        <div class="tag-stack">
                            <span class="tag tag-mint">{{ $barang->status_po }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="dish-info">
                        <div class="dish-header">
                            <h4>{{ $barang->nama }}</h4>
                            <span class="dish-price">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</span>
                        </div>
                        <p>{{ $barang->deskripsi }}</p>
                        <div class="dish-meta mt-2">
                            @if($isHabis)
                            <button type="button" class="btn btn-sm btn-secondary fw-bold px-3" disabled>
                                Stok Habis
                            </button>
                            @else
                                @auth
                                <a href="{{ route('pelanggan.produk', $barang->id) }}" class="btn btn-sm btn-warning fw-bold px-3">
                                    <i class="bi bi-bag-plus me-1"></i> Pesan Sekarang
                                </a>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-warning fw-bold px-3">
                                    Login untuk Pesan
                                </a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada menu yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>

        @if($barangs->count() > 6)
        <div class="text-center mt-5">
            <button type="button" id="btnLihatSemua" class="btn btn-outline-warning fw-bold px-4 py-2">
                Lihat Semua Produk ({{ $barangs->count() }})
            </button>
        </div>
        @endif
    </div>
</section><!-- /Menu Section -->

<!-- About Section -->
<section id="about" class="about section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Tentang Kami</h2>
        <p>Rainbow Roll Snack dibuat dengan bahan pilihan untuk kualitas rasa terbaik</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="visual-block">
                    <div class="main-image-wrapper">
                        <img src="{{ asset('image/toko-bawah.jpeg') }}" class="img-fluid rounded" alt="Rainbow Roll">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="info-block">
                    <span class="badge-label">Rainbow Roll Snack</span>
                    <h2>Renyah, Manis, dan Selalu Segar</h2>
                    <p class="lead-text">Setiap pesanan diproses dengan sistem Pre-Order agar kualitas dan kerenyahan camilan selalu terjaga saat Anda ambil.</p>
                </div>
            </div>
        </div>
    </div>
</section><!-- /About Section -->

@endsection

@push('scripts')
<script>
    const btnLihatSemua = document.getElementById('btnLihatSemua');
    const searchInput = document.getElementById('searchMenu');
    const pesanKosong = document.getElementById('pesanKosongSearch');
    let terbuka = false;

    if (btnLihatSemua) {
        btnLihatSemua.addEventListener('click', function () {
            terbuka = !terbuka;
            document.querySelectorAll('.menu-extra').forEach(el => {
                el.classList.toggle('d-none', !terbuka);
            });
            btnLihatSemua.textContent = terbuka
                ? 'Tampilkan Lebih Sedikit'
                : 'Lihat Semua Produk ({{ $barangs->count() }})';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            let tampil = 0;

            document.querySelectorAll('.produk-item').forEach(item => {
                const nama = item.dataset.nama || '';
                const cocok = nama.includes(keyword);

                if (keyword === '') {
                    item.classList.toggle('d-none', !terbuka && item.classList.contains('menu-extra'));
                    tampil++;
                } else {
                    item.classList.toggle('d-none', !cocok);
                    if (cocok) tampil++;
                }
            });

            if (btnLihatSemua) {
                btnLihatSemua.classList.toggle('d-none', keyword !== '');
            }
            if (pesanKosong) {
                pesanKosong.classList.toggle('d-none', tampil > 0 || keyword === '');
            }
        });
    }
</script>
@endpush