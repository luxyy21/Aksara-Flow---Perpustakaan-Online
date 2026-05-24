<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class DaftarSiswa extends Authenticatable
{
    use Notifiable;

    protected $table = 'daftar_siswas';

    protected $fillable = [
        'nama', 
        'email', 
        'password',
        'foto' 
    ];

    protected $hidden = [
        'password', 
        'remember_token'
    ];
}