<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'penulis',
        'deskripsi',
        'sampul',
        'tipe_sampul',
        'rating',
        'total_review',
        'kategori',
        'tahun_terbit',
        'halaman',
        'stok',
    ];

    public function peminjamans() {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }
    public function peminjaman() {
    return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function ratings() {
        return $this->hasMany(RatingBuku::class, 'buku_id');
    }
}