<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departemen;

class DashboardController extends Controller
{
    public function dataChart()
    {
        // Ambil semua departemen beserta jumlah pegawai
        $departemens = Departemen::withCount('pegawais')->get();

        // labels = nama departemen
        $labels = $departemens->pluck('nama')->toArray();

        // data = jumlah pegawai per departemen (kolom generated: pegawais_count)
        $data = $departemens->pluck('pegawais_count')->toArray();

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}
