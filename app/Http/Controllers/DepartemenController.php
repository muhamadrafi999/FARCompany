<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DepartemenExport;
use Barryvdh\DomPDF\Facade\Pdf;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemens = Departemen::all();
        return view('admin.departemen.index', compact('departemens'));
    }

    public function create()
    {
        return view('admin.departemen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required|min:5',
        ], [
            'nama.required' => 'Nama Departemen harus diisi.',
            'deskripsi.required' => 'Deskripsi Departemen harus diisi.',
            'lokasi.required' => 'Lokasi Departemen harus diisi.',
            'lokasi.min' => 'Lokasi Departemen harus diisi minimal 5 karakter.',
        ]);

        $departemen = Departemen::create($validated);

        if ($departemen) {
            return redirect()->route('admin.departemen.index')->with('success', 'Data Departemen berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data Departemen. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $departemen = Departemen::findOrFail($id);
        return view('admin.departemen.edit', compact('departemen'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required|min:5',
        ], [
            'nama.required' => 'Nama Departemen harus diisi.',
            'deskripsi.required' => 'Deskripsi Departemen harus diisi.',
            'lokasi.required' => 'Lokasi Departemen harus diisi.',
            'lokasi.min' => 'Lokasi Departemen harus diisi minimal 5 karakter.',
        ]);

        $departemen = Departemen::findOrFail($id);
        $update = $departemen->update($validated);

        if ($update) {
            return redirect()->route('admin.departemen.index')->with('success', 'Data Departemen berhasil diperbarui!');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui data Departemen. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        $departemen = Departemen::findOrFail($id);
        $hapus = $departemen->delete();

        if ($hapus) {
            return redirect()->route('admin.departemen.index')->with('success', 'Data Departemen berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus data Departemen. Silakan coba lagi.');
        }
    }

    public function exportExcel()
    {
        $fileName = 'data-departemen.xlsx';
        return Excel::download(new DepartemenExport, $fileName);
    }

    public function exportPdf()
    {
        $departemens = Departemen::all()->toArray();

        // share data ke view
        view()->share('departemens', $departemens);

        // load view PDF
        $pdf = Pdf::loadView('admin.departemen.export-pdf', [
            'departemens' => $departemens
        ]);

        $filename = 'data-departemen.pdf';

        return $pdf->download($filename);
    }

    public function trash()
    {
        $departemens = Departemen::onlyTrashed()->get();
        return view('admin.departemen.trash', compact('departemens'));
    }

    public function restore($id)
    {
        $departemen = Departemen::onlyTrashed()->find($id);

        if ($departemen) {
            $departemen->restore();
            return redirect()->route('admin.departemen.index')->with('success', 'Data Departemen berhasil dikembalikan!');
        }
    }

    public function deletePermanent($id)
    {
        $departemen = Departemen::onlyTrashed()->find($id);

        if ($departemen) {
            $departemen->forceDelete();
            return redirect()->route('admin.departemen.trash')->with('success', 'Data Departemen berhasil dihapus permanen!');
        }
    }

}
