<?php

namespace App\Policies;

use App\Models\User;

/**
 * Kebijakan akses data sensitif milik pengguna.
 */
class UserPolicy
{
    /**
     * Izinkan melihat nomor telepon terdekripsi hanya untuk pemilik data atau admin.
     */
    public function lihatTelepon(User $pengguna, User $target): bool
    {
        return $pengguna->isAdmin() || $pengguna->id === $target->id;
    }
}
