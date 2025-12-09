<?php

namespace App\Exports;

use App\Models\Departemen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DepartemenExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        return Departemen::all();
    }

    public function headings(): array
    {
        return [
            'Jumlah',
            'Nama Departemen',
            'Deskripsi',
            'Lokasi',
        ];
    }

    public function map($departemen): array
    {
        return [
            ++$this->key,
            $departemen->nama,
            $departemen->deskripsi,
            $departemen->lokasi,
        ];
    }
}
