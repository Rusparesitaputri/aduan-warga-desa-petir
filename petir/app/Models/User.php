<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany; // WAJIB ADA

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'google_id', 'avatar', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * INI ADALAH FUNGSI YANG DICARI LARAVEL
     * Pastikan namanya 'reports' (pakai s)
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
    public function notifications()
{
    return $this->hasMany(Notification::class);
}
}