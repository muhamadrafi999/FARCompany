@extends('templates.app')

@section('content')
<div class="w-75 mx-auto my-5 p-4">
    <h5 class="text-center mb-4">Edit Data Departemen</h5>
    <form method="POST" action="{{ route('admin.departemen.update', $departemen->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Departemen</label>
            <input type="text" id="nama" name="nama"
                value="{{ old('nama', $departemen->nama) }}"
                class="form-control @error('nama') is-invalid @enderror">
            @error('nama')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $departemen->deskripsi) }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi"
                value="{{ old('lokasi', $departemen->lokasi) }}"
                class="form-control @error('lokasi') is-invalid @enderror">
            @error('lokasi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <a href="{{ route('admin.departemen.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
    </form>
</div>
@endsection
