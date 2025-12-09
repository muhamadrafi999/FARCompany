<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Departemen;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PegawaiExport;
use Barryvdh\DomPDF\Facade\Pdf;


class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with(['departemen', 'perusahaan'])->get();
        return view('admin.pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $departemens = Departemen::all();
        $perusahaans = Perusahaan::all();
        return view('admin.pegawai.create', compact('departemens', 'perusahaans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawais,email',
            'no_hp' => 'required|string|max:15',
            'jabatan' => 'required|string|max:255',
            'departemen_id' => 'required|exists:departemens,id',
            'perusahaan_id' => 'required|exists:perusahaans,id',
        ], [
            'nama.required' => 'Nama pegawai harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'no_hp.required' => 'Nomor HP harus diisi.',
            'no_hp.max' => 'Nomor HP terlalu panjang.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'departemen_id.required' => 'Departemen harus dipilih.',
            'departemen_id.exists' => 'Departemen tidak valid.',
            'perusahaan_id.required' => 'Perusahaan harus dipilih.',
            'perusahaan_id.exists' => 'Perusahaan tidak valid.',
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'jabatan' => $request->jabatan,
            'departemen_id' => $request->departemen_id,
            'perusahaan_id' => $request->perusahaan_id,
        ]);

        return redirect()->route('admin.pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $departemens = Departemen::all();
        $perusahaans = Perusahaan::all();
        return view('admin.pegawai.edit', compact('pegawai', 'departemens', 'perusahaans'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawais,email,' . $pegawai->id,
            'no_hp' => 'required|string|max:15',
            'jabatan' => 'required|string|max:255',
            'departemen_id' => 'required|exists:departemens,id',
            'perusahaan_id' => 'required|exists:perusahaans,id',
        ], [
            'nama.required' => 'Nama pegawai harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh pegawai lain.',
            'no_hp.required' => 'Nomor HP harus diisi.',
            'no_hp.max' => 'Nomor HP terlalu panjang.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'departemen_id.required' => 'Departemen harus dipilih.',
            'departemen_id.exists' => 'Departemen tidak valid.',
            'perusahaan_id.required' => 'Perusahaan harus dipilih.',
            'perusahaan_id.exists' => 'Perusahaan tidak valid.',
        ]);

        $pegawai->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'jabatan' => $request->jabatan,
            'departemen_id' => $request->departemen_id,
            'perusahaan_id' => $request->perusahaan_id,
        ]);

        return redirect()->route('admin.pegawai.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('admin.pegawai.index')->with('success', 'Data pegawai berhasil dihapus!');
    }

    public function exportExcel()
    {
        $fileName = 'data-pegawai.xlsx';
        return Excel::download(new PegawaiExport, $fileName);
    }

    public function exportPdf()
    {
        $pegawais = Pegawai::with(['departemen', 'perusahaan'])->get()->toArray();

        $pdf = Pdf::loadView('admin.pegawai.export-pdf', compact('pegawais'));

        $filename = 'data-pegawai.pdf';
        return $pdf->download($filename);
    }

    public function trash()
    {
        $pegawais = Pegawai::onlyTrashed()->with(['departemen', 'perusahaan'])->get();
        return view('admin.pegawai.trash', compact('pegawais'));
    }

    public function restore($id)
    {
        $pegawai = Pegawai::onlyTrashed()->findOrFail($id);
        $pegawai->restore();

        return redirect()->route('admin.pegawai.trash')->with('success', 'Data pegawai berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $pegawai = Pegawai::onlyTrashed()->findOrFail($id);
        $pegawai->forceDelete();

        return redirect()->route('admin.pegawai.trash')->with('success', 'Data pegawai berhasil dihapus permanen!');
    }
}
