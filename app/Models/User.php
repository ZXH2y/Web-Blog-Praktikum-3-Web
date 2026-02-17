<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: User memiliki banyak Postingan
     */
    public function postingan()
    {
        return $this->hasMany(Postingan::class);
    }

    /**
     * Cek apakah user adalah admin
     */
    public function adalahAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
