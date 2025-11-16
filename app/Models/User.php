<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Wishlist;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        // ❌ BỎ 'password' => 'hashed' vì Laravel 9 không hỗ trợ
    ];

    // Quan hệ wishlist
    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    // Kiểm tra admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->is_admin == 1;
    }
}
