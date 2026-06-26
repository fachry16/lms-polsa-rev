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
        Schema::create('master_kurikulums', function (Blueprint $table) {
            $table->string('id_kurikulum', 20)->primary(); // Contoh: 'KUR-TI-2026'
            $table->string('id_prodi', 10);
            $table->string('nama_kurikulum', 100);
            $table->boolean('status_aktif')->default(false);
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
        Schema::dropIfExists('master_kurikulums');
        Schema::disableForeignKeyConstraints();
    }
};
