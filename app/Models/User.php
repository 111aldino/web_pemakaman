<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PETUGAS = 'petugas';
    public const ROLE_AHLI_WARIS = 'ahli_waris';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    public function isAhliWaris(): bool
    {
        return $this->role === self::ROLE_AHLI_WARIS;
    }

    /** Data ahli waris yang terhubung ke akun keluarga ini. */
    public function ahliWaris(): HasMany
    {
        return $this->hasMany(AhliWaris::class);
    }

    /** Pendaftaran jenazah yang dicatat oleh pengguna ini. */
    public function jenazahDicatat(): HasMany
    {
        return $this->hasMany(Jenazah::class, 'dicatat_oleh');
    }

    /** Retribusi yang pembayarannya dicatat oleh pengguna ini. */
    public function retribusiDicatat(): HasMany
    {
        return $this->hasMany(Retribusi::class, 'dicatat_oleh');
    }
}
