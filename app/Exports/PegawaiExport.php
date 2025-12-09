<?php

namespace App\Exports;

use App\Models\Pegawai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PegawaiExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        return Pegawai::all();
    }

    public function headings(): array
    {
        return [
            'Jumlah',
            'Nama',
            'Email',
            'No. Tlp',
            'Jabatan',
            'Departemen',
            'Perusahaan',
        ];
    }

    public function map($pegawai): array
    {
        return [
            ++$this->key,
            $pegawai->nama,
            $pegawai->email,
            $pegawai->no_hp,
            $pegawai->jabatan,
            $pegawai->departemen ? $pegawai->departemen->nama : '-',
            $pegawai->perusahaan ? $pegawai->perusahaan->nama_perusahaan : '-',
        ];
    }
}
