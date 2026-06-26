<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'master_mahasiswas';
    
    // 1. Kunci Primary Key harus diarahkan ke nim
    protected $primaryKey = 'nim'; 
    public $incrementing = false;
    protected $keyType = 'string';

    // 2. Daftarkan nim di fillable agar diizinkan masuk lewat form store()
    protected $fillable = [
        'nim', 
        'nama_mahasiswa', 
        'id_prodi', 
        'angkatan',  
        'status_mahasiswa',
        'kelas'
    ];

    public function prodi()
    {
        return $this->belongsTo(MasterProdi::class, 'id_prodi', 'id_prodi');
    }

    public function krs() {
    return $this->hasMany(TransaksiKrs::class, 'nim', 'nim');
    }

    public function details()
    {
        return $this->hasMany(DetailKrsMahasiswa::class, 'nim', 'nim');
    }

    public function getRouteKeyName()
    {
        return 'nim';
    }
}