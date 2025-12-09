@extends('templates.app')

@section('content')
<div class="container mt-4">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.pegawai.trash') }}" class="btn btn-success me-2">Data Sampah</a>
        <a href="{{ route('admin.pegawai.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.pegawai.exportPdf') }}" class="btn btn-danger me-2">Export (.pdf)</a>
        <a href="{{ route('admin.pegawai.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <h5 class="fw-bold mb-3">Data Pegawai</h5>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>Jumlah</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. Telp</th>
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
                    <td class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('admin.pegawai.edit', $pegawai->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                        <form action="{{ route('admin.pegawai.delete', $pegawai->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Belum ada data pegawai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
