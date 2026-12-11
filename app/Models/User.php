<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Buku;
use App\Models\Peminjaman;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Pengaturan tipe data
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Mengecek apakah pengguna adalah admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relasi Baca Nanti
    public function bukuTersimpan()
    {
        return $this->belongsToMany(
            Buku::class,
            'baca_nanti',
            'user_id',
            'buku_id'
        )->withTimestamps();
    }

    // Relasi Peminjaman
    public function peminjaman()
    {
        return $this->hasMany(
            Peminjaman::class,
            'user_id'
        );
    }
}