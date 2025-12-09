@extends('templates.app')

@section('content')
<div class="container mt-4">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.departemen.trash') }}" class="btn btn-success me-2">Data Sampah</a>
        <a href="{{ route('admin.departemen.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.departemen.exportPdf') }}" class="btn btn-danger me-2">Export (.pdf)</a>
        <a href="{{ route('admin.departemen.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>
    <h5 class="fw-bold mb-3">Data Departemen</h5>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>Jumlah</th>
                <th>Nama Departemen</th>
                <th>Deskripsi</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departemens as $key => $item)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('admin.departemen.edit', $item->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                        <form method="POST" action="{{ route('admin.departemen.delete', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data departemen.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
