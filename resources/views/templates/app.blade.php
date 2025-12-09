<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <link rel="shortcut icon" href="{{ asset('assets/Logo_FARCompany.png') }}" type="image/x-icon">
   <title>FAR Company</title>

   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   <!-- Internal CSS -->
   <style>
    html, body {
        height: 100%;
        background-color: #f4f8fc;
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        flex-direction: column;
    }

    .navbar {
        background: linear-gradient(90deg, #1565c0, #1e88e5);
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.15);
        padding: 0.8rem 1rem;
        transition: background 0.4s ease;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        font-size: 1.4rem;
        font-weight: 600;
        color: #fff;
    }

    .navbar-brand img {
        height: 48px;
        margin-right: 10px;
        transition: transform 0.3s ease;
    }

    .navbar-brand:hover img {
        transform: scale(1.1);
    }

    .navbar-nav {
        margin: 0 auto;
    }

    .navbar-nav .nav-link {
        color: #f1faff !important;
        font-weight: 500;
        padding: 10px 18px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
        background-color: rgba(255,255,255,0.15);
        color: #fff !important;
        transform: translateY(-1px);
    }

    .btn-primary {
        background: linear-gradient(45deg, #2196f3, #42a5f5);
        border: none;
        border-radius: 8px;
        padding: 8px 18px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #1976d2, #2196f3);
        transform: scale(1.05);
    }

    .btn-danger {
        background: linear-gradient(45deg, #ef5350, #e53935);
        border: none;
        border-radius: 8px;
        padding: 8px 18px;
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        background: linear-gradient(45deg, #c62828, #e53935);
        transform: scale(1.05);
    }

    main {
        flex: 1 0 auto;
        padding: 50px 0;
    }

    .footer {
        flex-shrink: 0;
        background: linear-gradient(90deg, #1565c0, #1976d2);
        color: white;
        box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.1);
        margin-top: auto;
    }

    .footer h6 {
        border-bottom: 2px solid #64b5f6;
        display: inline-block;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }

    .footer-link {
        color: #e3f2fd;
        text-decoration: none;
        display: block;
        margin-bottom: 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .footer-link:hover {
        color: #fff;
        padding-left: 5px;
    }

    .social-icon {
        display: inline-block;
        width: 38px;
        height: 38px;
        line-height: 38px;
        text-align: center;
        background-color: rgba(255,255,255,0.15);
        border-radius: 50%;
        color: white;
        margin-right: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background-color: #64b5f6;
        color: #0d47a1;
        transform: rotate(10deg);
    }

    .footer-bottom {
        background-color: #0d47a1;
        padding: 12px 0;
    }

    a, button {
        transition: all 0.3s ease;
    }
   </style>
</head>


<body>
   <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/Logo_FARCompany.png') }}" alt="Logo">
                FAR Company
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav text-center">
                @if (Auth::check() && Auth::user()->role == 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.departemen.index') }}">Data Departemen</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.perusahaan.index')}}">Data Perusahaan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.pegawai.index')}}">Data Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.wawancara.index') }}">Data Wawancara</a></li>
                @elseif (Auth::check() && Auth::user()->role == 'user')
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Perusahaan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('lamar.create') }}">Lamar Pekerjaan</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Perusahaan</a></li>
                @endif
                </ul>

                <div class="d-flex align-items-center ms-auto">
                @if (Auth::check())
                    <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                    <a href="{{ route('signup') }}" class="btn btn-primary">Sign Up</a>
                @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer mt-auto">
    <div class="container py-5">
        <div class="row justify-content-center text-center text-md-start align-items-start">
            <div class="col-md-3 d-flex flex-column align-items-center align-items-md-start mb-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('assets/Logo_FARCompany.png') }}" alt="Logo FAR" style="height:55px; margin-right:10px;">
                    <h5 class="fw-bold text-white mb-0">FAR Company</h5>
                </div>
                <p class="text-white-50 small text-center text-md-start">
                FAR Company adalah sistem manajemen kepegawaian modern yang membantu perusahaan dalam mengelola data pegawai, wawancara, dan lain-lain secara efisien.
                </p>
            </div>

            <div class="col-md-3 d-flex flex-column align-items-center align-items-md-center mb-4">
                <h6 class="fw-semibold text-white text-center mb-3">Navigasi</h6>
                <a href="{{ route('home') }}" class="footer-link text-center">Beranda</a>
                <a href="{{ route('about') }}" class="footer-link text-center">Tentang Perusahaan</a>
            </div>

            <div class="col-md-3 d-flex flex-column align-items-center align-items-md-end mb-4">
                <h6 class="fw-semibold text-white text-center mb-3">Hubungi Kami</h6>
                <p class="text-white-50 small mb-1"><i class="fas fa-map-marker-alt me-2"></i>Jl. Pertanian PPMKP No. 12, Bogor</p>
                <p class="text-white-50 small mb-1"><i class="fas fa-envelope me-2"></i>farcompany@gmail.com</p>
                <p class="text-white-50 small"><i class="fas fa-phone me-2"></i>+62 838-0561-2985</p>
            </div>
        </div>
    </div>

    <div class="footer-bottom text-center">
        <p class="mb-0 text-white-50 small">
            &copy; {{ date('Y') }} FAR Company — Sistem Kepegawaian. All rights reserved.
        </p>
    </div>
    </footer>


    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    {{-- CDN Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('script')
</body>
</html>
