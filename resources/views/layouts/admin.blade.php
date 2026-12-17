<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Dashboard - Rainbow Roll Snack')</title>
    <link href="{{ asset('template/admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,400,600,700,800" rel="stylesheet">
    <link href="{{ asset('template/admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body,
        #content-wrapper {
            background-color: #1a1a1a !important;
            color: #f4f4f4;
        }

        .sidebar {
            background: linear-gradient(180deg, #161616 10%, #241e16 100%) !important;
            border-right: 1px solid #333;
        }

        .sidebar .sidebar-brand {
            color: #f5a623 !important;
        }

        .sidebar .nav-item .nav-link {
            color: #cfcfcf !important;
        }

        .sidebar .nav-item .nav-link:hover,
        .sidebar .nav-item.active .nav-link {
            color: #f5a623 !important;
            font-weight: 700;
        }

        .sidebar-heading {
            color: #888 !important;
        }

        .topbar {
            background-color: #202020 !important;
            border-bottom: 1px solid #333;
        }

        .card-dark {
            background-color: #242424;
            border: 1px solid #333;
            border-radius: 10px;
            color: #f4f4f4;
        }

        .card-dark .card-header {
            background-color: #1e1e1e;
            border-bottom: 1px solid #333;
            color: #f5a623;
            font-weight: 700;
        }

        .stat-card {
            background-color: #242424;
            border: 1px solid #333;
            border-radius: 10px;
            border-left: 4px solid #f5a623;
        }

        .stat-card.border-info-custom {
            border-left-color: #36b9cc;
        }

        .stat-card.border-success-custom {
            border-left-color: #1cc88a;
        }

        .stat-card.border-danger-custom {
            border-left-color: #e74a3b;
        }

        .table-dark-custom {
            color: #f4f4f4;
            margin-bottom: 0;
        }

        .table-dark-custom thead th {
            background-color: #1e1e1e;
            color: #f5a623;
            border-color: #383838;
            white-space: nowrap;
        }

        .table-dark-custom tbody td {
            border-color: #333;
            vertical-align: middle;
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

        .form-control-dark {
            background-color: #1a1a1a;
            border: 1px solid #444;
            color: #f4f4f4;
        }

        .form-control-dark:focus {
            background-color: #1a1a1a;
            border-color: #f5a623;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(245, 166, 35, 0.25);
        }

        /* Memperbaiki warna input readonly & disabled agar tetap gelap */
        .form-control-dark:read-only,
        .form-control-dark[readonly],
        .form-control-dark:disabled {
            background-color: #161616 !important;
            border-color: #383838 !important;
            color: #f4f4f4 !important;
            opacity: 1 !important;
        }

        /* Pastikan warna kuning pada Total Tagihan tetap mencolok */
        .form-control-dark.text-warning:read-only {
            color: #f5a623 !important;
        }
    </style>
    @stack('styles')
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('kasir.pesanan.index') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="sidebar-brand-text mx-2">Rainbow Roll</div>
            </a>

            <hr class="sidebar-divider my-0 border-secondary">

            @if(Auth::user()->role === 'manager')
            <hr class="sidebar-divider border-secondary">
            <div class="sidebar-heading">Manajemen</div>

            <li class="nav-item {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('manager.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('manager.produk.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('manager.produk.index') }}">
                    <i class="fas fa-fw fa-box-open"></i>
                    <span>Kelola Produk</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('manager.users.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('manager.users.index') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Kelola Pengguna</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role === 'kasir')
            <hr class="sidebar-divider border-secondary">
            <div class="sidebar-heading">Transaksi</div>

            <li class="nav-item {{ request()->routeIs('kasir.pesanan.index') || request()->routeIs('kasir.pesanan.show') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kasir.pesanan.index') }}">
                    <i class="fas fa-fw fa-cash-register"></i>
                    <span>Kelola Pesanan</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('kasir.pesanan.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kasir.pesanan.create') }}">
                    <i class="fas fa-fw fa-plus-circle"></i>
                    <span>Buat Pesanan</span>
                </a>
            </li>
            @endif

            <hr class="sidebar-divider border-secondary">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('katalog') }}" target="_blank">
                    <i class="fas fa-fw fa-store"></i>
                    <span>Lihat Katalog</span>
                </a>
            </li>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-dark topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3 text-warning">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="text-white font-weight-bold d-none d-sm-inline">
                        {{ ucfirst(Auth::user()->role) }} Panel &mdash; Rainbow Roll Snack
                    </span>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-light small">
                                    {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                                </span>
                                <i class="fas fa-user-circle fa-lg text-warning"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow bg-dark border-secondary">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-light">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-warning"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <!-- Main Content -->
                <div class="container-fluid">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    @endif
                    @if($errors->any())
                    <div class="alert alert-danger small">
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <footer class="sticky-footer bg-transparent border-top border-secondary mt-4">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto text-secondary">
                        <span>Copyright &copy; Rainbow Roll Snack {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('template/admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/admin/js/sb-admin-2.min.js') }}"></script>
    @stack('scripts')
</body>

</html>