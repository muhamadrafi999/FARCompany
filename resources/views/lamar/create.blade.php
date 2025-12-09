@extends('templates.app')

@section('content')
<div class="container mt-5">
    <h4 class="fw-bold mb-4 text-center">Formulir Lamaran Pekerjaan</h4>

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <form action="{{ route('lamar.store') }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-light">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Pelamar</label>
            <input type="text" name="nama_pelamar" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jabatan yang Dilamar</label>
            <input type="text" name="jabatan_dilamar" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Lamaran</label>
            <input type="date" name="tgl_lamaran" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Upload CV</label>
            <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
        </div>

        <div class="text-end">
            <button class="btn btn-primary">Kirim Lamaran</button>
        </div>
    </form>
</div>
@endsection
