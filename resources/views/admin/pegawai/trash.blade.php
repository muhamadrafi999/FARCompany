@extends('templates.app')

@section('content')
<div class="container mt-4">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-secondary me-2">Kembali</a>
    </div>

    <h5 class="fw-bold mb-3 text-center">Data Sampah Pegawai</h5>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>Jumlah</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th>Perusahaan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pegawais as $index => $pegawai)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pegawai->nama }}</td>
                    <td>{{ $pegawai->email }}</td>
                    <td>{{ $pegawai->no_hp }}</td>
                    <td>{{ $pegawai->jabatan }}</td>
                    <td>{{ $pegawai->departemen->nama ?? '-' }}</td>
                    <td>{{ $pegawai->perusahaan->nama_perusahaan ?? '-' }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <form action="{{ route('admin.pegawai.restore', $pegawai->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-success">Kembalikan</button>
                            </form>

                            <form action="{{ route('admin.pegawai.deletePermanent', $pegawai->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Tidak ada data di sampah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
