<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKrsMahasiswa extends Model
{
    protected $table = 'detail_krs_mahasiswa';
    protected $fillable = ['id_krs', 'nim', 'nilai_angka', 'nilai_huruf', 'status_lulus'];

    public function mahasiswa()
    {
        return $this->belongsTo(MasterMahasiswa::class, 'nim', 'nim');
    }
}