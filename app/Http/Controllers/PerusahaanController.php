<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PerusahaanExport;
use Barryvdh\DomPDF\Facade\Pdf;

class PerusahaanController extends Controller
{
    public function index()
    {
        $perusahaans = Perusahaan::all();
        return view('admin.perusahaan.index', compact('perusahaans'));
    }

    public function create()
    {
        return view('admin.perusahaan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tahun_berdiri' => 'required|digits:4|integer',
            'alamat' => 'required|string',
            'bidang_usaha' => 'required|string',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan harus diisi.',
            'tahun_berdiri.required' => 'Tahun berdiri harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'bidang_usaha.required' => 'Bidang usaha harus diisi.',
        ]);

        Perusahaan::create($validated);
        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        return view('admin.perusahaan.edit', compact('perusahaan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tahun_berdiri' => 'required|digits:4|integer',
            'alamat' => 'required|string',
            'bidang_usaha' => 'required|string',
        ]);

        $perusahaan = Perusahaan::findOrFail($id);
        $perusahaan->update($validated);

        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        $perusahaan->delete();

        return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil dihapus!');
    }

    public function exportExcel()
    {
        $fileName = 'data-perusahaan.xlsx';
        return Excel::download(new PerusahaanExport, $fileName);
    }

    public function exportPdf()
    {
        $perusahaans = Perusahaan::all();

        $data = [
            'perusahaans' => $perusahaans
        ];

        $pdf = Pdf::loadView('admin.perusahaan.export-pdf', $data);

        return $pdf->download('data-perusahaan.pdf');
    }

    public function trash()
    {
        $perusahaans = Perusahaan::onlyTrashed()->get();
        return view('admin.perusahaan.trash', compact('perusahaans'));
    }

    public function restore($id)
    {
        $perusahaan = Perusahaan::onlyTrashed()->find($id);

        if ($perusahaan) {
            $perusahaan->restore();
            return redirect()->route('admin.perusahaan.index')->with('success', 'Data perusahaan berhasil dikembalikan!');
        }
    }

    public function deletePermanent($id)
    {
        $perusahaan = Perusahaan::onlyTrashed()->find($id);

        if ($perusahaan) {
            $perusahaan->forceDelete();
            return redirect()->route('admin.perusahaan.trash')->with('success', 'Data perusahaan berhasil dihapus permanen!');
        }
    }
}
