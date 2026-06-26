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
        Schema::create('pivot_jabatan_dosens', function (Blueprint $table) {
            $table->id();
            $table->string('id_dosen', 30);
            $table->string('id_jabatan', 10);
            $table->string('id_prodi', 10)->nullable();
            $table->timestamps();

            // Relasi pengunci
            $table->foreign('id_dosen')->references('id_dosen')->on('master_dosens')->onDelete('cascade');
            $table->foreign('id_jabatan')->references('id_jabatan')->on('master_jabatans')->onDelete('restrict');
            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pivot_jabatan_dosens');
    }
};
