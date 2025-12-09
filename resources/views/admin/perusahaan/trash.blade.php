@extends('templates.app')

@section('content')
<div class="container mt-4">
    {{-- Notifikasi sukses dan error --}}
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    {{-- Tombol kembali --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-secondary me-2">Kembali</a>
    </div>

    <h5 class="fw-bold mb-3 text-center">Data Sampah Perusahaan</h5>

    {{-- Tabel Data --}}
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
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $item->nama_perusahaan }}</td>
                    <td>{{ $item->tahun_berdiri }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->bidang_usaha }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <form action="{{ route('admin.perusahaan.restore', $item->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-success">Kembalikan</button>
                            </form>

                            <form action="{{ route('admin.perusahaan.delete_permanent', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data di sampah.</td>
                    </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
