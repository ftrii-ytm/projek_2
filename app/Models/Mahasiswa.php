<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ([
        'nim',
        'nama_mahasiswa',
        'prodi_id',
        'alamat',
        'email',
        'no_telp',
        'foto'
    ]);

    public function prodi()
    {
        return $this->belongsTo (Prodi::class);
    }
}
