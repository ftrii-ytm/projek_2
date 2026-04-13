<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nim');  // Nomor Induk Mahasiswa
            $table->string('nama_mahasiswa');
            $table->foreignId('prodi_id')->constrained('prodis')->onUpdate('cascade')->onDelete('cascade'); // Relasi dengan tabel prodis
            $table->string('alamat');
            $table->string('email');
            $table->string('no_telp');
            $table->string('foto'); 
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};

class Mahasiswa extends Model
{
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }
}
