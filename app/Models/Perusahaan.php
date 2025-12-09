<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perusahaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_perusahaan',
        'tahun_berdiri',
        'alamat',
        'bidang_usaha',
    ];

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class);
    }
}
