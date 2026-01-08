<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // Model: User
    // - Menyimpan data pengguna: name, email, password, role, managed_modules
    // - Role: 'admin', 'staff', 'public'
    // - managed_modules: array berisi nama modul yang bisa dikelola oleh staff
    // - Gunakan trait HasFactory dan Notifiable
    // @use HasFactory<\Database\Factories\UserFactory>
    use HasFactory, Notifiable;

    // The attributes that are mass assignable.
    //
    // @var list<string>
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'managed_modules',
    ];

    // The attributes that should be hidden for serialization.
    //
    // @var list<string>
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Get the attributes that should be cast.
    //
    // @return array<string, string>
    // Casts penting: email_verified_at ke datetime, password di-hash otomatis,
    // managed_modules disimpan sebagai array di database.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'managed_modules' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
