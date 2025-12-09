<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class LamaranController extends Controller
{
    public function create()
    {
        return view('lamar.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_pelamar' => 'required|string|max:255',
            'jabatan_dilamar' => 'required|string|max:255',
            'tgl_lamaran' => 'required|date',
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        // Mulai transaksi
        DB::beginTransaction();

        try {
            // Simpan file CV
            $filePath = $request->file('cv')->store('cv', 'public');

            // Simpan data lamaran
            $lamaran = Lamaran::create([
                'nama_pelamar' => $request->nama_pelamar,
                'jabatan_dilamar' => $request->jabatan_dilamar,
                'tgl_lamaran' => $request->tgl_lamaran,
                'cv' => $filePath,
            ]);

            // Simpan log aktivitas
            DB::table('log_activity')->insert([
                'user_name' => $request->nama_pelamar,
                'activity' => 'Mengirim lamaran pekerjaan',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Commit transaksi
            DB::commit();

            return redirect()->route('home')->with('success', 'Lamaran berhasil dikirim!');
        } catch (\Exception $e) {
            // Rollback transaksi
            DB::rollBack();

            // Hapus file CV jika sudah ter-upload
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $lamarans = Lamaran::latest()->get();
        return view('admin.wawancara.index', compact('lamarans'));
    }

    public function destroy($id)
    {
        $lamaran = Lamaran::findOrFail($id);
        $lamaran->delete();

        return redirect()->route('admin.wawancara.index')->with('success', 'Data pelamar berhasil dihapus sementara.');
    }

    public function trash()
    {
        $lamarans = Lamaran::onlyTrashed()->get();
        return view('admin.wawancara.trash', compact('lamarans'));
    }

    public function restore($id)
    {
        $lamaran = Lamaran::onlyTrashed()->findOrFail($id);
        $lamaran->restore();

        return redirect()->route('admin.wawancara.trash')->with('success', 'Data pelamar berhasil dikembalikan.');
    }

    public function deletePermanent($id)
    {
        $lamaran = Lamaran::onlyTrashed()->findOrFail($id);

        if ($lamaran->cv && Storage::disk('public')->exists($lamaran->cv)) {
            Storage::disk('public')->delete($lamaran->cv);
        }

        $lamaran->forceDelete();

        return redirect()->route('admin.wawancara.trash')->with('success', 'Data pelamar dihapus permanen.');
    }
}
