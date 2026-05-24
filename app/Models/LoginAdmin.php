<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class LoginAdmin extends Authenticatable
{
    use Notifiable;
    protected $table = 'login_admins';
    protected $fillable = ['nama', 'email', 'password', 'foto']; 
    protected $hidden = ['password', 'remember_token'];
}