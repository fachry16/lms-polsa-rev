<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterAwalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Isi Data Jabatan Terlebih Dahulu
        DB::table('master_jabatans')->insert([
            ['id_jabatan' => 'DSN', 'nama_jabatan' => 'Dosen Pengampu', 'created_at' => now(), 'updated_at' => now()],
            ['id_jabatan' => 'KPD', 'nama_jabatan' => 'Ketua Program Studi (Kaprodi)', 'created_at' => now(), 'updated_at' => now()],
            ['id_jabatan' => 'BPM', 'nama_jabatan' => 'Badan Penjaminan Mutu (BPM)', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Isi Data Tahun Ajaran Awal
        DB::table('master_tahun_ajarans')->insert([
            [
                'id_tahun_ajaran' => '20261', 
                'nama_tahun_ajaran' => '2026/2027 Ganjil', 
                'status_aktif' => true, // Set langsung aktif biar bisa dipakai simulasi
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'id_tahun_ajaran' => '20262', 
                'nama_tahun_ajaran' => '2026/2027 Genap', 
                'status_aktif' => false, 
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);
    }
}