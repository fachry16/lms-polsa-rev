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
        Schema::table('master_mahasiswas', function (Blueprint $table) {
            // Menambahkan kolom kelas (A atau B) setelah kolom angkatan
            $table->string('kelas', 10)->after('angkatan')->default('A'); 
        });
    }

    public function down(): void
    {
        Schema::table('master_mahasiswas', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });
    }
};
