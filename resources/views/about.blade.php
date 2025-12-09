@extends('templates.app')

@section('content')
<section class="hero-section text-center text-white d-flex align-items-center justify-content-center"
    style="
        background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80')
                    center/cover no-repeat;
        height: 70vh;
        position: relative;
        border-radius: 10px;
        overflow: hidden;
    ">

    <div class="overlay"
            style="background: rgba(0,0,0,0.45); position:absolute; inset:0; backdrop-filter: blur(2px);">
    </div>

    <div class="container position-relative z-2">
        <h1 class="fw-bold display-5 mb-3 animate__animated animate__fadeInDown">
            Tentang FAR Company
        </h1>
        <p class="lead animate__animated animate__fadeInUp">
            Mengenal lebih dekat perusahaan kami dan perjalanan menuju sistem kepegawaian modern
        </p>
    </div>
</section>
<section class="py-5 bg-white" style="border-radius: 10px;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Sejarah Berdirinya Perusahaan</h2>
            <p class="text-muted" style="max-width: 700px; margin: 0 auto;">
                FAR Company berdiri pada tahun <strong>2025</strong> sebagai inisiatif kecil di bidang teknologi informasi
                untuk membantu perusahaan dalam mengelola data pegawai dengan lebih efisien.
                Kini, kami berkembang menjadi platform digital kepegawaian yang dipercaya oleh berbagai instansi di seluruh Indonesia.
            </p>
        </div>
    </div>
</section>
<section class="py-5" style="background-color: #f4f8fc;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid rounded shadow-sm" alt="Latar Belakang Perusahaan">
            </div>
            <div class="col-md-6">
                <h3 class="fw-bold text-primary mb-3">Latar Belakang</h3>
                <p class="text-muted">
                Melihat banyaknya perusahaan yang masih menggunakan sistem manual dalam pengelolaan kepegawaian,
                FAR Company hadir untuk membawa solusi digital yang efisien, akurat, dan mudah diakses.
                </p>
                <h4 class="fw-semibold mt-4">Visi</h4>
                <p class="text-muted">Menjadi perusahaan penyedia solusi sistem kepegawaian digital terbaik di Indonesia.</p>
                <h4 class="fw-semibold mt-3">Misi</h4>
                <ul class="text-muted">
                    <li>Menyediakan platform yang aman dan mudah digunakan.</li>
                    <li>Mendukung efisiensi kerja HR dan manajemen perusahaan.</li>
                    <li>Terus berinovasi mengikuti perkembangan teknologi modern.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="py-5 bg-white" style="border-radius: 10px;">
    <div class="container text-center">
        <h2 class="fw-bold text-primary mb-4">Informasi Singkat</h2>
        <p class="text-muted mb-4" style="max-width: 700px; margin: 0 auto;">
            FAR Company meyakini bahwa keberhasilan sebuah organisasi ditentukan oleh kualitas dan
            kesejahteraan para pegawainya.Karena itu, kami berfokus menghadirkan solusi digital yang
            memudahkan perusahaan dalam mengelola data kepegawaian secara efektif dan berkelanjutan.
        </p>

        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                <div class="text-primary mb-3"><i class="fas fa-calendar-check fa-2x"></i></div>
                <h6 class="fw-semibold">Tahun Berdiri</h6>
                <p class="text-muted small">2025</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                <div class="text-primary mb-3"><i class="fas fa-map-marker-alt fa-2x"></i></div>
                <h6 class="fw-semibold">Kantor Pusat</h6>
                <p class="text-muted small">Bogor, Jawa Barat</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                <div class="text-primary mb-3"><i class="fas fa-cogs fa-2x"></i></div>
                <h6 class="fw-semibold">Layanan Utama</h6>
                <p class="text-muted small">
                    Pengembangan sistem informasi kepegawaian berbasis web yang efisien dan mudah digunakan.
                </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
