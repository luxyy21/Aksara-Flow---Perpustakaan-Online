<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class LoginSiswa extends Authenticatable
{
    protected $table = 'login_siswas'; 

    protected $fillable = [
        'id',
        'nama',
        'email',
        'password',
        'foto',
    ];

    public $incrementing = true;
    protected $primaryKey = 'id';
    public function getAuthPassword()
    {
        return $this->password;
    }
}