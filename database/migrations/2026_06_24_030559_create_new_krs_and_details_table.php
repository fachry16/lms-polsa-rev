<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABEL UTAMA KRS (HEADER KELAS)
        Schema::create('transaksi_krs', function (Blueprint $table) {
            $table->id('id_krs');
            $table->string('id_tahun_ajaran', 10);
            $table->string('id_prodi', 10);
            $table->string('id_matakuliah', 20);
            $table->string('id_dosen', 30)->nullable(); // Set Dosen di sini sekarang!
            $table->integer('semester_berjalan'); // Semester matkul saat dibuka (misal semester 4)
            $table->timestamps();

            $table->foreign('id_tahun_ajaran')->references('id_tahun_ajaran')->on('master_tahun_ajarans')->onDelete('cascade');
            $table->foreign('id_prodi')->references('id_prodi')->on('master_prodis')->onDelete('cascade');
            $table->foreign('id_matakuliah')->references('id_matakuliah')->on('master_matakuliahs')->onDelete('cascade');
            $table->foreign('id_dosen')->references('id_dosen')->on('master_dosens')->onDelete('set null');
        });

        // 2. TABEL DETAIL MAHASISWA (ANGGOTA KELAS)
        Schema::create('detail_krs_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_krs');
            $table->string('nim', 20);
            $table->integer('nilai_angka')->nullable();
            $table->string('nilai_huruf', 5)->nullable();
            $table->string('status_lulus', 30)->default('Belum Dinilai');
            $table->timestamps();

            $table->foreign('id_krs')->references('id_krs')->on('transaksi_krs')->onDelete('cascade');
            $table->foreign('nim')->references('nim')->on('master_mahasiswas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_krs_mahasiswa');
        Schema::dropIfExists('transaksi_krs');
    }
};