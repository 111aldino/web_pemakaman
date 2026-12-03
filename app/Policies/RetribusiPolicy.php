<?php

namespace App\Policies;

use App\Models\Retribusi;
use App\Models\User;

class RetribusiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function view(User $user, Retribusi $retribusi): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        // Ahli waris hanya melihat retribusi lahan keluarganya.
        return $retribusi->lahanMakam?->jenazah
            ?->ahliWaris()->where('user_id', $user->id)->exists() ?? false;
    }

    public function catatBayar(User $user, Retribusi $retribusi): bool
    {
        return ($user->isAdmin() || $user->isPetugas())
            && $retribusi->status === Retribusi::BELUM;
    }

    public function delete(User $user, Retribusi $retribusi): bool
    {
        // Retribusi lunas tidak dapat dihapus; salah terbit hanya oleh Admin.
        return $user->isAdmin() && $retribusi->status === Retribusi::BELUM;
    }
}
