<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $table = 'aktivitas'; 

    protected $fillable = [
        'siswa_id',
        'admin_id',
        'judul',
        'pesan',
        'warna',
    ];
}