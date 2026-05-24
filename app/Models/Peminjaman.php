<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'siswa_id', 
        'nama_siswa',
        'buku_id', 
        'tanggal_pinjam', 
        'batas_kembali',
        'tanggal_kembali', 
        'denda',
        'status'
    ];

    public function buku() {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
    

    public function siswa() {
        return $this->belongsTo(LoginSiswa::class, 'siswa_id');
    }
}