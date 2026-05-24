<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class DaftarAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'daftar_admins';
    protected $fillable = ['nama', 'email', 'password', 'foto'];

    public function getAuthPassword()
    {
        return $this->password;
    }
}