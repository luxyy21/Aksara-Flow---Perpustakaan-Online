<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarBuku extends Model
{
    protected $table = 'komentar_buku';

    protected $fillable = [
        'buku_id',
        'siswa_id',
        'nama_siswa',
        'komentar',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function siswa()
    {
        return $this->belongsTo(LoginSiswa::class, 'siswa_id');
    }
}