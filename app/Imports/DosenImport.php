<?php

namespace App\Imports;

use App\Models\MasterDosen;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class DosenImport implements ToModel, WithHeadingRow, WithUpserts
{
    public function model(array $row)
    {
        if (!isset($row['nidn'])) {
            return null;
        }

        return new MasterDosen([
            'id_dosen'     => $row['nidn'],
            'nama_dosen'   => $row['nama'],
            'id_prodi'     => $row['kode_prodi'],
            'id_jabatan'   => $row['kode_jabatan'] ?? 'DSN', // Default jadi Dosen Pengampu jika kosong
            'status_dosen' => $row['status'] ?? 'Aktif',
        ]);
    }

    public function uniqueBy()
    {
        return 'id_dosen'; // Kunci acuan deteksi data ganda (NIDN)
    }
}