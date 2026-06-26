<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiKrs extends Model
{
    use HasFactory;

    protected $table = 'transaksi_krs';
    protected $primaryKey = 'id_krs';

    protected $fillable = [
        'id_tahun_ajaran',
        'id_prodi',
        'id_matakuliah',
        'id_dosen',
        'semester_berjalan',
        'kelas'
    ];

    // Relasi ke Detail Mahasiswa (Satu kelas berisi banyak mahasiswa)
    public function details()
    {
        return $this->hasMany(DetailKrsMahasiswa::class, 'id_krs', 'id_krs');
    }

    public function matakuliah()
    {
        return $this->belongsTo(MasterMatakuliah::class, 'id_matakuliah', 'id_matakuliah');
    }

    public function prodi()
    {
        return $this->belongsTo(MasterProdi::class, 'id_prodi', 'id_prodi');
    }

    public function dosen()
    {
        return $this->belongsTo(MasterDosen::class, 'id_dosen', 'id_dosen');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(MasterTahunAjaran::class, 'id_tahun_ajaran', 'id_tahun_ajaran');
    }
}