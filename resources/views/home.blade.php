@extends('templates.app')

@section('content')
@if (Session::has('success'))
    <div class="alert alert-success w-100 text-center shadow-sm">
        {{ Session::get('success') }}
    </div>
@endif

@if (Auth::check() && !Session::has('success'))
    <div class="alert alert-primary w-100 text-center shadow-sm">
        Selamat datang, <b>{{ Auth::user()->name }}</b>!
    </div>
@endif


@if (Session::get('logout'))
    <div class="alert alert-warning w-100 text-center shadow-sm">
        {{ Session::get('logout') }}
    </div>
@endif

<section class="hero-section text-center text-white d-flex align-items-center justify-content-center"
    style="
        background: url('https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?auto=format&fit=crop&w=1600&q=80')
                    center/cover no-repeat;
        height: 80vh;
        position: relative;
        overflow: hidden;
        border-radius: 10px;
    ">

    <div class="overlay"
            style="background: rgba(0,0,0,0.45); position:absolute; inset:0; backdrop-filter: blur(2px);">
    </div>

    <div class="container position-relative z-2">
        <h1 class="fw-bold display-4 mb-3 animate__animated animate__fadeInDown">
            Selamat Datang di FAR Company
        </h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp">
            Sistem Manajemen Kepegawaian Modern dan Efisien
        </p>

        @if (!Auth::check())
            <a href="{{ route('login') }}" class="btn btn-light btn-lg shadow-sm me-2">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </a>
            <a href="{{ route('signup') }}" class="btn btn-outline-light btn-lg shadow-sm">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
            </a>
        @else
            <a href="{{ route('about') }}" class="btn btn-light btn-lg shadow-sm">
                <i class="fas fa-building me-2"></i>Detail Perusahaan
            </a>
        @endif
    </div>
</section>

<section class="py-5 bg-white" style="border-radius: 10px;">
    <div class="container text-center">
        <h2 class="fw-bold text-primary mb-4">Tentang FAR Company</h2>
        <p class="text-muted mb-5" style="max-width: 700px; margin: 0 auto;">
            FAR Company adalah platform sistem kepegawaian yang membantu perusahaan mengelola data karyawan,
            dan wawancara dengan efisien. Dengan sistem berbasis web, semua data terintegrasi
            dan mudah diakses oleh admin maupun pengguna.
        </p>
    </div>
</section>

<section class="py-5" style="background-color: #f4f8fc;">
    <div class="container text-center">
        <h2 class="fw-bold text-primary mb-5">Fitur Unggulan Kami</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow">
                <div class="text-primary mb-3"><i class="fas fa-users fa-3x"></i></div>
                <h5 class="fw-semibold">Manajemen Data Pegawai</h5>
                <p class="text-muted small mt-2">Kelola data pegawai dengan mudah, mulai dari biodata, dan jabatan</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow">
                <div class="text-primary mb-3"><i class="fas fa-building fa-3x"></i></div>
                <h5 class="fw-semibold">Data Departemen & Perusahaan</h5>
                <p class="text-muted small mt-2">Mengelola data departemen & perusahaan dengan mudah</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow">
                <div class="text-primary mb-3"><i class="fas fa-handshake fa-3x"></i></div>
                <h5 class="fw-semibold">Manajemen Wawancara</h5>
                <p class="text-muted small mt-2">Mengelola data kandidat yang akan diwawancara dengan efisien</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
