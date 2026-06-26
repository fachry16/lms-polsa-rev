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
        Schema::create('master_kelas', function (Blueprint $table) {
            $table->id('id_kelas'); // BigInt Auto Increment
            $table->string('nama_kelas', 20); // Contoh: 'TI 3A'
            $table->string('id_prodi', 10);
            $table->string('id_tahun_ajaran', 10);
            $table->integer('semester_kelas');
            $table->timestamps();

            // Relasi
            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('restrict');
            $table->foreign('id_tahun_ajaran')->references('id_tahun_ajaran')->on('master_tahun_ajarans')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_kelas');
    }
};
