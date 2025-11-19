<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
        $table->id();                      // Kolom primary key id (auto increment)
        $table->string('nama');            // Nama siswa
        $table->string('nisn')->unique();  // Nomor induk siswa nasional, unik
        $table->foreignId('kelas_id')      // Relasi ke tabel 'kelases'
              ->nullable()
              ->constrained('kelases')
              ->onDelete('set null');
        $table->string('jenis_kelamin')->nullable();  // Jenis kelamin (L/P)
        $table->date('tanggal_lahir')->nullable();    // Tanggal lahir
        $table->string('alamat')->nullable();         // Alamat
        $table->timestamps();   
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
