<?php

namespace App\Policies;

use App\Models\LahanMakam;
use App\Models\User;

class LahanMakamPolicy
{
    public function view(User $user, LahanMakam $lahan): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        return $lahan->jenazah
            ?->ahliWaris()->where('user_id', $user->id)->exists() ?? false;
    }

    public function delete(User $user, LahanMakam $lahan): bool
    {
        // Lahan dipesan/terisi tidak dapat dihapus.
        return $user->isAdmin() && $lahan->status === LahanMakam::STATUS_KOSONG;
    }
}
