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
        Schema::create('master_matakuliahs', function (Blueprint $table) {
            $table->string('id_matakuliah', 20)->primary();
            $table->string('nama_matakuliah', 150);
            $table->integer('sks'); // <-- Cukup satu kolom ini saja, pakdhe!
            $table->integer('semester_rekomendasi');
            $table->string('id_prodi', 10);
            $table->string('id_kurikulum', 10);
            $table->string('id_dosen', 30);
            $table->timestamps();

            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('restrict');
            $table->foreign('id_kurikulum')->references('id_kurikulum')->on('master_kurikulums')->onDelete('restrict');
        });
    }
};
