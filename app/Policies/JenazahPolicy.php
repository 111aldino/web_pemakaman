<?php

namespace App\Policies;

use App\Models\Jenazah;
use App\Models\User;

class JenazahPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function view(User $user, Jenazah $jenazah): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        // Ahli waris hanya dapat melihat data keluarganya sendiri.
        return $jenazah->ahliWaris()->where('user_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function update(User $user, Jenazah $jenazah): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Petugas hanya dapat mengubah pendaftaran miliknya yang masih menunggu.
        return $user->isPetugas()
            && $jenazah->dicatat_oleh === $user->id
            && $jenazah->status_pendaftaran === Jenazah::MENUNGGU;
    }

    public function verify(User $user, Jenazah $jenazah): bool
    {
        // Admin tidak dapat memverifikasi pendaftaran yang ia ajukan sendiri.
        return $user->isAdmin() && $jenazah->dicatat_oleh !== $user->id;
    }

    public function delete(User $user, Jenazah $jenazah): bool
    {
        return $user->isAdmin();
    }
}
