<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public $timestamps = false;
    protected $fillable = ['username', 'password'];
    protected $hidden = ['password'];

    // Tabel users tidak punya kolom remember_token
    protected $rememberTokenName = '';
}