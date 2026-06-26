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
        Schema::create('master_mahasiswas', function (Blueprint $table) {
            $table->string('nim', 20)->primary();
            $table->string('nama_mahasiswa', 150);
            $table->string('id_prodi', 10);
            $table->integer('angkatan'); // Contoh: 2025
            $table->integer('semester_sekarang');
            $table->string('status_mahasiswa', 20)->default('Aktif'); // Aktif, Lulus, Cuti
            $table->timestamps();

            // Relasi
            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_mahasiswas');
    }
};
