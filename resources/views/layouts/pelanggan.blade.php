<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>@yield('title', 'Rainbow Roll Snack')</title>

  <!-- Favicons -->
  <link href="{{ asset('template/Flavora/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('template/Flavora/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Poppins:wght@300;400;500;600;700&family=Marcellus:wght@400&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files dari Flavora -->
  <link href="{{ asset('template/Flavora/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template/Flavora/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('template/Flavora/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('template/Flavora/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template/Flavora/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

  <!-- Main CSS File dari Flavora -->
  <link href="{{ asset('template/Flavora/assets/css/main.css') }}" rel="stylesheet">

  @stack('styles')
</head>

<body class="@yield('body-class', 'index-page')">

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:rainbowroll@example.com">rainbowroll@example.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+62 812-3456-7890</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="{{ route('katalog') }}" class="logo d-flex align-items-center">
          <h1 class="sitename">Rainbow Roll</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="{{ route('katalog') }}#hero" class="{{ request()->routeIs('katalog') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('katalog') }}#menu">Menu</a></li>
            <li><a href="{{ route('katalog') }}#about">Tentang</a></li>
            @auth
              @if(Auth::user()->role === 'pelanggan')
                <li><a href="{{ route('pelanggan.pesanan') }}" class="{{ request()->routeIs('pelanggan.pesanan*') ? 'active' : '' }}">Pesanan Saya</a></li>
              @elseif(Auth::user()->role === 'kasir')
                <li><a href="{{ route('kasir.pesanan.index') }}">Panel Kasir</a></li>
              @elseif(Auth::user()->role === 'manager')
                <li><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
              @endif
              <li class="dropdown">
                <a href="#"><span>{{ Auth::user()->nama }}</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li>
                    <form action="{{ route('logout') }}" method="POST">
                      @csrf
                      <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin keluar?')">
                        Keluar
                      </button>
                    </form>
                  </li>
                </ul>
              </li>
            @else
              <li><a href="{{ route('login') }}">Masuk</a></li>
              <li><a href="{{ route('register') }}">Daftar</a></li>
            @endauth
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>
    </div>

  </header>

  <main class="main">
    @if(session('success'))
      <div class="container" style="margin-top: 130px;">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  <footer id="footer" class="footer dark-background">
    <div class="container">
      <div class="row gy-3">
        <div class="col-lg-4 col-md-6 d-flex">
          <i class="bi bi-geo-alt icon"></i>
          <div class="address">
            <h4>Alamat</h4>
            <p>Jl. Rainbow Roll Snack No. 1</p>
            <p>Indonesia</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 d-flex">
          <i class="bi bi-telephone icon"></i>
          <div>
            <h4>Kontak</h4>
            <p>
              <strong>HP:</strong> <span>+62 812-3456-7890</span><br>
              <strong>Email:</strong> <span>rainbowroll@example.com</span>
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 d-flex">
          <i class="bi bi-clock icon"></i>
          <div>
            <h4>Jam Operasional</h4>
            <p>
              <strong>Senin - Minggu:</strong> <span>09:00 - 21:00 WIB</span>
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Rainbow Roll Snack</strong> <span>All Rights Reserved</span></p>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files dari Flavora -->
  <script src="{{ asset('template/Flavora/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('template/Flavora/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('template/Flavora/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('template/Flavora/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('template/Flavora/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('template/Flavora/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>

  <!-- Main JS File dari Flavora -->
  <script src="{{ asset('template/Flavora/assets/js/main.js') }}"></script>

  @stack('scripts')
</body>

</html>