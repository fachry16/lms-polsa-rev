<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterDosen extends Model
{
    use HasFactory;

    protected $table = 'master_dosens';
    protected $primaryKey = 'id_dosen';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_dosen',
        'nama_dosen',
        'status_dosen'
    ];

    // RELASI MANY TO MANY KE JABATAN
    public function jabatans()
    {
        return $this->belongsToMany(MasterJabatan::class, 'pivot_jabatan_dosens', 'id_dosen', 'id_jabatan')
                    ->withPivot('id_prodi'); // Biar data prodinya ikut terbawa
    }

    public function prodiYangDibawahi()
    {
        $cek = DB::table('pivot_jabatan_dosens')
                 ->where('id_dosen', $this->id_dosen)
                 ->where('id_jabatan', 'KAPRODI') // Mengunci kode jabatan kaprodi
                 ->first();

        // Jika dia memang kaprodi, kembalikan kode prodinya (misal: 'TI'), jika bukan kembalikan null
        return $cek ? $cek->id_prodi : null;
    }

}