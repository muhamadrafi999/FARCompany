@extends('templates.app')

@section('content')
<div class="container mt-4">
    <h4 class="fw-bold mb-3 text-center">Edit Data Pegawai</h4>

    <form action="{{ route('admin.pegawai.update', $pegawai->id) }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf
        @method('PUT')

        {{-- Nama dan Email --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nama Pegawai</label>
                <input type="text" name="nama" value="{{ old('nama', $pegawai->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Nomor HP dan Jabatan --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pegawai->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror">
                @error('no_hp')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jabatan</label>
                <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" class="form-control @error('jabatan') is-invalid @enderror">
                @error('jabatan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Departemen dan Perusahaan --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Departemen</label>
                <select name="departemen_id" class="form-select @error('departemen_id') is-invalid @enderror">
                    <option value="">-- Pilih Departemen --</option>
                    @foreach ($departemens as $departemen)
                        <option value="{{ $departemen->id }}" {{ old('departemen_id', $pegawai->departemen_id) == $departemen->id ? 'selected' : '' }}>
                            {{ $departemen->nama }}
                        </option>
                    @endforeach
                </select>
                @error('departemen_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Perusahaan</label>
                <select name="perusahaan_id" class="form-select @error('perusahaan_id') is-invalid @enderror">
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach ($perusahaans as $perusahaan)
                        <option value="{{ $perusahaan->id }}" {{ old('perusahaan_id', $pegawai->perusahaan_id) == $perusahaan->id ? 'selected' : '' }}>
                            {{ $perusahaan->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
                @error('perusahaan_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-start mt-3">
            <a href="{{ route('admin.pegawai.index') }}" class="btn btn-secondary me-2">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
