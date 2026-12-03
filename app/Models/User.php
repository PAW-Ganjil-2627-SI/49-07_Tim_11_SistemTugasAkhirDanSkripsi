<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Tabel users gabungan (kolom: id, nama, username, email, password, role) tanpa created_at/updated_at.
    // Role: admin | dosen | mahasiswa | staff
    protected $table = 'users';
    public $timestamps = false;

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    // Kompatibilitas dengan kode modul Pembimbing & Data Mahasiswa yang memakai $user->name
    public function getNameAttribute(): string
    {
        return (string) $this->nama;
    }

    // Bidang minat yang diampu dosen (profil dosen)
    public function bidangMinats()
    {
        return $this->belongsToMany(BidangMinat::class, 'bidang_minat_dosen', 'dosen_id', 'bidang_minat_id')->withPivot('profil');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
