<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Daftar Akun - Rainbow Roll Snack</title>
    <link href="{{ asset('template/admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,400,600,700,800" rel="stylesheet">
    <link href="{{ asset('template/admin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
    body.bg-rainbow-dark {
        background: linear-gradient(rgba(18, 18, 18, 0.78), rgba(18, 18, 18, 0.85)),
                    url("{{ asset('images/bg-slide-1.jpg') }}") center/cover no-repeat fixed;
        /* Ganti 'images/bg-slide-1.jpg' dengan nama file foto background toko kamu */
    }
    .btn-rainbow {
        background-color: #f5a623;
        border-color: #f5a623;
        color: #1a1a1a;
    }
    .btn-rainbow:hover {
        background-color: #d98f16;
        border-color: #d98f16;
        color: #fff;
    }
    .link-rainbow {
        color: #d98f16;
    }
    .link-rainbow:hover {
        color: #b8760d;
    }
    </style>
</head>
<body class="bg-rainbow-dark">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900 font-weight-bold">Daftar Pelanggan Baru</h1>
                            <p class="text-muted small">Buat akun untuk memesan Rainbow Roll Snack</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger small">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form class="user" action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="nama" class="form-control form-control-user"
                                    placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
                            </div>
                            <div class="form-group">
                                <input type="text" name="nomer_telepon" class="form-control form-control-user"
                                    placeholder="Nomor Telepon (untuk login)" value="{{ old('nomer_telepon') }}" required>
                            </div>
                            <div class="form-group">
                                <input type="password" name="password" class="form-control form-control-user"
                                    placeholder="Password (min. 6 karakter)" required>
                            </div>
                            <div class="form-group">
                                <input type="password" name="password_confirmation" class="form-control form-control-user"
                                    placeholder="Konfirmasi Password" required>
                            </div>
                            <button type="submit" class="btn btn-rainbow btn-user btn-block font-weight-bold">
                                Daftar Sekarang
                            </button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a class="small link-rainbow font-weight-bold" href="{{ route('register') }}">Belum punya akun? Daftar sebagai Pelanggan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('template/admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/admin/js/sb-admin-2.min.js') }}"></script>
</body>
</html>