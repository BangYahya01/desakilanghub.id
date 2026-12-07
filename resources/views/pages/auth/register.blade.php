<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>DESA KILANG - Register</title>

    <!-- Custom fonts -->
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Custom styles -->
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body.bg-gradient-primary {
            background: linear-gradient(135deg, #047857 0%, #111827 100%);
        }

        .bg-register-image {
            background: url("{{ asset('galeri/Kabkilang1.jpeg') }}") no-repeat center;
            background-size: contain;
            min-height: 100%;
            background-color: rgba(5, 150, 105, 0.08);
            background-blend-mode: soft-light;
        }

        .quick-bar {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            box-sizing: border-box;
            background: #ffffff;
            border-radius: 12px;
            padding: 12px 16px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
        }

        .quick-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .quick-links .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 999px;
            background: transparent;
            color: #1b1b18;
            transition: transform .2s ease, opacity .2s ease;
        }

        .quick-links .pill:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* ==== Strict palette: emerald & charcoal (no blue) ==== */
        .text-primary {
            color: #047857 !important;
        }

        .text-info {
            color: #334155 !important;
        }

        .text-warning {
            color: #0f172a !important;
        }

        .text-success {
            color: #059669 !important;
        }

        .form-control-user:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 8px rgba(5, 150, 105, 0.4) !important;
        }

        .btn-primary,
        .btn-primary:focus {
            background-color: #059669 !important;
            border-color: #059669 !important;
            color: #fff !important;
        }

        .btn-primary:hover,
        .btn-primary:active {
            background-color: #047857 !important;
            border-color: #047857 !important;
        }
    </style>
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="mb-4">
            <div class="quick-bar">
                <div class="quick-links">
                    <a href="/profil-desa" class="pill">
                        <i class="fas fa-home text-primary"></i> Profil Desa
                    </a>
                    <a href="/pemerintah-desa" class="pill">
                        <i class="fas fa-users text-success"></i> Pemerintahan Desa
                    </a>
                    <a href="/layanan-desa" class="pill">
                        <i class="fas fa-concierge-bell text-warning"></i> Layanan Desa
                    </a>
                    <a href="/galeri-desa" class="pill">
                        <i class="fas fa-images text-danger"></i> Galeri Desa
                    </a>
                    <a href="/kontak-operasional" class="pill">
                        <i class="fas fa-address-book text-info"></i> Kontak & Jam Operasional
                    </a>
                </div>
            </div>
        </div>



        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">

                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-register-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Registrasi</h1>
                                    </div>

                                    <!-- Form Register -->
                                    <form action="/register" method="POST" class="user">
                                        @csrf

                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user" name="name"
                                                placeholder="Full Name" value="{{ old('name') }}">
                                        </div>

                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user" name="email"
                                                placeholder="Email Address" value="{{ old('email') }}">
                                        </div>

                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                name="password" placeholder="Password">
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Register
                                        </button>
                                    </form>

                                    <hr>

                                    <div class="text-center">
                                        <a class="small" href="{{ route('login') }}">Login</a>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>

</body>

</html>
