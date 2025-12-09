@extends('templates.app')

@section('content')
    <div class="container py-5">
        <!-- Header Dashboard -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Dashboard Admin</h2>
            <p class="text-muted">Selamat datang di panel kontrol FAR Company</p>
        </div>

        <!-- Kartu info -->
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="text-success mb-2">
                        <i class="fas fa-sitemap fa-2x"></i>
                    </div>
                    <h6 class="fw-semibold mb-1">Data Departemen</h6>
                    <p class="text-muted small mb-2">Kelola informasi mengenai departemen terkait</p>
                    <a href="{{ route('admin.departemen.index') }}" class="btn btn-outline-success btn-sm">Lihat</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="text-primary mb-2">
                        <i class="fas fa-building fa-2x"></i>
                    </div>
                    <h6 class="fw-semibold mb-1">Data Perusahaan</h6>
                    <p class="text-muted small mb-2">Kelola informasi mengenai perusahaan perusahaan</p>
                    <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-outline-primary btn-sm">Lihat</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="text-info mb-2">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <h6 class="fw-semibold mb-1">Data Pegawai</h6>
                    <p class="text-muted small mb-2">Kelola data pegawai yang sedang aktif</p>
                    <a href="{{ route('admin.pegawai.index') }}" class="btn btn-outline-info btn-sm">Lihat</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="text-warning mb-2">
                        <i class="fas fa-comments fa-2x"></i>
                    </div>
                    <h6 class="fw-semibold mb-1">Data Wawancara</h6>
                    <p class="text-muted small mb-2">Melihat data yang mau diwawancara</p>
                    <a href="{{ route('admin.wawancara.index') }}" class="btn btn-outline-warning btn-sm">Lihat</a>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <h5 class="my-3">Grafik Jumlah Pegawai per Departemen</h5>
            <div class="row mt-5">
                <div class="col-12">
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    let labels = null;
    let data = null;

    $(function(){
        $.ajax({
            url: "{{ route('admin.dashboard.chart') }}",
            method: "GET",
            success: function(response) {
                labels = response.labels;
                data = response.data;
                chartBar()
            },
            error: function(err) {
                alert('Gagal mengambil data untuk grafik!');
            }
        });
    });

    const ctx = document.getElementById('chartBar');
    function chartBar() {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pegawai Per Departemen',
                    data: data,
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
@endpush
