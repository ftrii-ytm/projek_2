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
        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nidn');  // Nomor Induk Dosen Nasional
            $table->string('nama_dosen');
            $table->string('gelar');
            $table->string('email_dosen');
            $table->string('telpon_dosen');
            $table->foreignId('id_fakultas')->constrained('fakultas')->onUpdate('cascade')->onDelete('cascade'); // Relasi ke tabel fakultas
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};

class Dosen extends Model
{
    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'id_fakultas');
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_dosen');
    }
}

