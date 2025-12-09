@extends('templates.app')

@section('content')
<div class="w-75 mx-auto my-5 p-4">
    <h5 class="text-center mb-4">Tambah Data Departemen</h5>
    <form method="POST" action="{{ route('admin.departemen.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Departemen</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror">
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" class="form-control @error('lokasi') is-invalid @enderror">
            @error('lokasi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <a href="{{ route('admin.departemen.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button type="submit" class="btn btn-primary">Tambah Data</button>
    </form>
</div>
@endsection
