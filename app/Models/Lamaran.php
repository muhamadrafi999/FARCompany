<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lamaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_pelamar',
        'jabatan_dilamar',
        'tgl_lamaran',
        'cv',
    ];
}
