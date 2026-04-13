<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
   use HasFactory;

   protected $table ='dosens';
   protected $fillable = ['nidn', 'nama_dosen', 'gelar', 'alamat', 'no_telp', 'email', 'prodi_id'];


   public function prodi()
{
    return $this->belongsTo(Prodi::class, 'prodi_id');
}
}
