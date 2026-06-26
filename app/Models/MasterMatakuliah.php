<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterMatakuliah extends Model
{
    use HasFactory;
    protected $table = 'master_matakuliahs';
    protected $primaryKey = 'id_matakuliah'; // Kode MK, misal: TI402
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_matakuliah', 'nama_matakuliah', 'sks', 'semester_rekomendasi', 'id_prodi', 'id_kurikulum', 'id_dosen'
    ];

    public function prodi() {
        return $this->belongsTo(MasterProdi::class, 'id_prodi', 'id_prodi');
    }

    public function kurikulum() {
        return $this->belongsTo(MasterKurikulum::class, 'id_kurikulum', 'id_kurikulum');
    }

    public function dosen() {
        return $this->belongsTo(MasterDosen::class, 'id_dosen', 'id_dosen');
    }
}