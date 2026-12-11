<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'age',
        'city',
        'role',
        'img'
    ];

    protected $hidden = [
        "password"
    ];

    protected $casts = [
        "password" => "hashed"
    ];

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
}
