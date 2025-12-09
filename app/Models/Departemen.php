<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departemen extends Model
{
    use SoftDeletes;

    protected $fillable = ['nama', 'deskripsi', 'lokasi'];

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class);
    }
}
