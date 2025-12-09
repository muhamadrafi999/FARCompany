<?php

namespace App\Exports;

use App\Models\Perusahaan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PerusahaanExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        return Perusahaan::all();
    }

    public function headings(): array
    {
        return [
            'Jumlah',
            'Nama Perusahaan',
            'Tahun Berdiri',
            'Alamat',
            'Bidang Usaha',
        ];
    }

    public function map($perusahaan): array
    {
        return [
            ++$this->key,
            $perusahaan->nama_perusahaan,
            $perusahaan->tahun_berdiri,
            $perusahaan->alamat,
            $perusahaan->bidang_usaha,
        ];
    }
}
