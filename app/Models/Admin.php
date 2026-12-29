<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class Admin extends Authenticatable
{

use  HasApiTokens,  HasFactory, Notifiable;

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
