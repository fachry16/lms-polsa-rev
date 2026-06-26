<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterProdi extends Model
{
    use HasFactory;

    // 1. Kasih tahu Laravel kalau Primary Key kita BUKAN "id" (karena kita pakai id_prodi)
    protected $primaryKey = 'id_prodi';

    // 2. Kasih tahu kalau Primary Key kita bertipe String, bukan Auto Increment Integer
    public $incrementing = false;
    protected $keyType = 'string';

    // 3. DAFTARKAN KOLOM YANG BOLEH DIISI 
    protected $fillable = [
        'id_prodi',
        'nama_prodi',
        'jenjang'
    ];
}