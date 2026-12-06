<?php

namespace App\Policies;

use App\Models\Peminjaman;
use App\Models\User;

class PeminjamanPolicy
{
    public function view(User $pengguna, Peminjaman $peminjaman): bool
    {
        return $pengguna->isAdmin() || $pengguna->id === $peminjaman->user_id;
    }

    public function update(User $pengguna, Peminjaman $peminjaman): bool
    {
        return $pengguna->isAdmin() || $pengguna->id === $peminjaman->user_id;
    }

    public function delete(User $pengguna, Peminjaman $peminjaman): bool
    {
        return $pengguna->isAdmin() || $pengguna->id === $peminjaman->user_id;
    }
}
