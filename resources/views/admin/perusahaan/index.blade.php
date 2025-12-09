@extends('templates.app')

@section('content')
<div class="container mt-4">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.perusahaan.trash') }}" class="btn btn-success me-2">Data Sampah</a>
        <a href="{{ route('admin.perusahaan.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.perusahaan.exportPdf') }}" class="btn btn-danger me-2">Export (.pdf)</a>
        <a href="{{ route('admin.perusahaan.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <h5 class="fw-bold mb-3">Data Perusahaan</h5>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>Jumlah</th>
                <th>Nama Perusahaan</th>
                <th>Tahun Berdiri</th>
                <th>Alamat</th>
                <th>Bidang Usaha</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($perusahaans as $key => $item)
                <tr>
                    <td class="text-center">{{ $key+1 }}</td>
                    <td>{{ $item->nama_perusahaan }}</td>
                    <td>{{ $item->tahun_berdiri }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->bidang_usaha }}</td>
                    <td class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('admin.perusahaan.edit', $item->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                        <form action="{{ route('admin.perusahaan.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data perusahaan.</td>
                    </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
