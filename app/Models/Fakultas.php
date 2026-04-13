<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    use HasFactory;

    // Nama tabel (jika tidak menggunakan plural otomatis)
    protected $table = 'fakultas';

    // Kolom yang dapat diisi mass-assignment
    protected $fillable = [
        'nama_fakultas',
        'dekan_fakultas',
        'alamat_fakultas',
        'telpon_fakultas',
    ];

    // Relasi ke dosen
    public function dosen()
    {
        return $this->hasMany(Dosen::class, 'id_fakultas');
    }

    // Relasi ke mahasiswa
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_fakultas');
    }
}
