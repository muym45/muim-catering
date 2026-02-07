<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi ke pengiriman
    public function pengirimans()
    {
        return $this->hasMany(Pengiriman::class, 'id_user');
    }

    // Scope untuk role
    public function scopeAdmin($query)
    {
        return $query->where('level', 'admin');
    }

    public function scopeOwner($query)
    {
        return $query->where('level', 'owner');
    }

    public function scopeKurir($query)
    {
        return $query->where('level', 'kurir');
    }

    // Check role
    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isOwner()
    {
        return $this->level === 'owner';
    }

    public function isKurir()
    {
        return $this->level === 'kurir';
    }
}