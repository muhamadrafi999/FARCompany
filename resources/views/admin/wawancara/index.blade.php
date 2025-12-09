@extends('templates.app')

@section('content')
<div class="container mt-4">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.wawancara.trash') }}" class="btn btn-success me-2 m-2">Data Sampah</a>
    </div>

    <h5 class="fw-bold mb-3">Data Lamaran Masuk</h5>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>No</th>
                <th>Nama Pelamar</th>
                <th>Jabatan Dilamar</th>
                <th>Tanggal Lamaran</th>
                <th>CV</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lamarans as $key => $item)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $item->nama_pelamar }}</td>
                    <td>{{ $item->jabatan_dilamar }}</td>
                    <td>{{ $item->tgl_lamaran }}</td>
                    <td>
                        <a href="{{ asset('storage/'.$item->cv) }}" target="_blank" class="btn btn-sm btn-info">Lihat CV</a>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.wawancara.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada lamaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
