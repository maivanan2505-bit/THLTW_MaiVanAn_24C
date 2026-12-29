<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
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

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }
}
