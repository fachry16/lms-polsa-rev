<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'master_tahun_ajarans';
    protected $primaryKey = 'id_tahun_ajaran'; // Misal: 20261 (artinya 2026/2027 Ganjil)
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tahun_ajaran',
        'nama_tahun_ajaran',
        'status_aktif' // Isinya cuma boleh 'Aktif' atau 'Tidak Aktif'
    ];
}