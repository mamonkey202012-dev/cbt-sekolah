<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // AMAN: Menggunakan array()
    protected $fillable = array(
        'name',
        'email',
        'password',
    );

    protected $hidden = array(
        'password',
        'remember_token',
    );

    protected function casts(): array
    {
        return array(
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        );
    }

    /**
     * Menentukan rute pendaratan pasca-otentikasi berdasarkan peran pengguna.
     */
    public function getRedirectRouteName(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'guru'  => 'guru.dashboard',
            'siswa' => 'siswa.dashboard',
            default => 'dashboard',
        };
    }
}