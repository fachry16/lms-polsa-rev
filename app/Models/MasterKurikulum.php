<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterKurikulum extends Model
{
    use HasFactory;

    protected $table = 'master_kurikulums';
    protected $primaryKey = 'id_kurikulum';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_kurikulum', 
        'id_prodi', 
        'nama_kurikulum', 
        'status_kurikulum'
    ];
}