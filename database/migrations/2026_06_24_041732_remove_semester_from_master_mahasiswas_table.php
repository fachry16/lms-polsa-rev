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
            $table->dropColumn('semester_sekarang'); // Kita hapus dari master
        });
    }

    public function down(): void
    {
        Schema::table('master_mahasiswas', function (Blueprint $table) {
            $table->integer('semester_sekarang')->default(1);
        });
    }
};
