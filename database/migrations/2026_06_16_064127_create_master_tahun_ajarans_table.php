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
        Schema::create('master_tahun_ajarans', function (Blueprint $table) {
            $table->string('id_tahun_ajaran', 10)->primary(); // Contoh: '20261'
            $table->string('nama_tahun_ajaran', 50); // Contoh: '2026/2027 Ganjil'
            $table->boolean('status_aktif')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_tahun_ajarans');
    }
};
