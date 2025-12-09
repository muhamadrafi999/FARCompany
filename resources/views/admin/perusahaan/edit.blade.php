@extends('templates.app')

@section('content')
<div class="w-75 mx-auto my-5 p-4">
    <h5 class="text-center mb-4">Edit Data Perusahaan</h5>

    <form method="POST" action="{{ route('admin.perusahaan.update', $perusahaan->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
            <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}" class="form-control @error('nama_perusahaan') is-invalid @enderror">
            @error('nama_perusahaan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tahun_berdiri" class="form-label">Tahun Berdiri</label>
            <input type="number" id="tahun_berdiri" name="tahun_berdiri" value="{{ old('tahun_berdiri', $perusahaan->tahun_berdiri) }}" class="form-control @error('tahun_berdiri') is-invalid @enderror">
            @error('tahun_berdiri')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $perusahaan->alamat) }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="bidang_usaha" class="form-label">Bidang Usaha</label>
            <input type="text" id="bidang_usaha" name="bidang_usaha" value="{{ old('bidang_usaha', $perusahaan->bidang_usaha) }}" class="form-control @error('bidang_usaha') is-invalid @enderror">
            @error('bidang_usaha')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
    </form>
</div>
@endsection
