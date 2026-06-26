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
        Schema::create('master_dosens', function (Blueprint $table) {
            $table->string('id_dosen', 30)->primary(); // NIDN
            $table->string('nama_dosen', 150);
            $table->string('id_prodi', 10);
            $table->string('status_dosen', 20)->default('Aktif');
            $table->timestamps();

            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_dosens');
    }
};
