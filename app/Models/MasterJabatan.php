<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterJabatan extends Model
{
    use HasFactory;

    protected $table = 'master_jabatans';
    protected $primaryKey = 'id_jabatan'; // Misal: DSN, KAPRODI
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_jabatan', 'nama_jabatan'];

    // Relasi Many-to-Many ke Dosen (Jika di seeder pakdhe pakai pivot)
    public function dosens()
    {
        return $this->belongsToMany(MasterDosen::class, 'pivot_jabatan_dosens', 'id_jabatan', 'id_dosen');
    }
}