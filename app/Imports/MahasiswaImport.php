<?php

namespace App\Imports;

use App\Models\MasterMahasiswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class MahasiswaImport implements ToModel, WithHeadingRow, WithUpserts
{
    public function model(array $row)
    {
        // Jika baris NIM kosong, abaikan baris ini
        if (!isset($row['nim'])) {
            return null;
        }

        return new MasterMahasiswa([
            'nim'              => $row['nim'],
            'nama_mahasiswa'   => $row['nama'],
            'id_prodi'         => $row['kode_prodi'],
            'angkatan'         => $row['angkatan'],
            'kelas'            => $row['kelas'] ?? 'A', // Default ke Kelas A jika di Excel kosong
            'status_mahasiswa' => $row['status'] ?? 'Aktif',
        ]);
    }

    /**
     * Tentukan kolom apa yang menjadi acuan untuk mendeteksi data kembar (Upsert)
     */
    public function uniqueBy()
    {
        return 'nim'; // Mengacu pada Primary Key unik (NIM)
    }
}