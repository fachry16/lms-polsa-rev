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
        Schema::create('pivot_krs_mahasiswas', function (Blueprint $table) {
            $table->id('id_krs'); // BigInt Auto Increment
            $table->string('nim', 20);
            $table->unsignedBigInteger('id_kelas');
            $table->string('id_tahun_ajaran', 10);
            $table->timestamps();

            // Relasi
            $table->foreign('nim')->references('nim')->on('master_mahasiswas')->onDelete('restrict');
            $table->foreign('id_kelas')->references('id_kelas')->on('master_kelas')->onDelete('restrict');
            $table->foreign('id_tahun_ajaran')->references('id_tahun_ajaran')->on('master_tahun_ajarans')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pivot_krs_mahasiswas');
    }
};
