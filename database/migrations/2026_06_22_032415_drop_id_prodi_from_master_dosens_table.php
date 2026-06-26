<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_dosens', function (Blueprint $table) {
            // 1. Putus dulu hubungan foreign key constraint-nya
            $table->dropForeign('master_dosens_id_prodi_foreign');
            
            // 2. Baru hapus kolom id_prodi secara permanen
            $table->dropColumn('id_prodi');
        });
    }

    public function down(): void
    {
        Schema::table('master_dosens', function (Blueprint $table) {
            // Kembalikan jika suatu saat melakukan migrate:rollback
            $table->string('id_prodi', 10)->nullable();
            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('restrict');
        });
    }
};