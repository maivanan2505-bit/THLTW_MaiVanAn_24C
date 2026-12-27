<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Member extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['full_name', 'email', 'password', 'phone', 'address', 'avatar', 'status'];

    protected $hidden = ['password', 'remember_token', 'reset_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'status' => 'integer', 'reset_expires' => 'datetime'];
    }
}