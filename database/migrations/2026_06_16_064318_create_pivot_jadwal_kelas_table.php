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
        Schema::create('pivot_jadwal_kelas', function (Blueprint $table) {
            $table->id('id_plotting'); // BigInt Auto Increment
            $table->unsignedBigInteger('id_kelas');
            $table->string('id_matakuliah', 20);
            $table->string('id_dosen', 20);
            $table->timestamps();

            // Relasi
            $table->foreign('id_kelas')->references('id_kelas')->on('master_kelas')->onDelete('restrict');
            $table->foreign('id_matakuliah')->references('id_matakuliah')->on('master_matakuliahs')->onDelete('restrict');
            $table->foreign('id_dosen')->references('id_dosen')->on('master_dosens')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pivot_jadwal_kelas');
    }
};
