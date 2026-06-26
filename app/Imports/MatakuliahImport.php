<?php

namespace App\Imports;

use App\Models\MasterMatakuliah;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class MatakuliahImport implements ToModel, WithHeadingRow, WithUpserts
{
    public function model(array $row)
    {
        // Jika kolom kode_mk kosong, lewati baris ini
        if (!isset($row['kode_mk'])) {
            return null;
        }

        return new MasterMatakuliah([
            'id_matakuliah'        => $row['kode_mk'],
            'nama_matakuliah'      => $row['nama_mk'],
            'sks'                  => $row['sks'],
            'semester_rekomendasi' => $row['semester'],
            'id_prodi'             => $row['kode_prodi'],
            'id_kurikulum'         => $row['kode_kurikulum'],
            'id_dosen'             => $row['nidn_dosen'], // Menangkap NIDN pengampu tunggal dari Excel
        ]);
    }

    /**
     * Acuan pendeteksi data kembar berdasarkan Primary Key (Kode MK)
     */
    public function uniqueBy()
    {
        return 'id_matakuliah';
    }
}