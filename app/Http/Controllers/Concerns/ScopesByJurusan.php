<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Helper otorisasi data per-jurusan untuk controller admin.
 *
 * Aturan:
 * - Super Admin (role 0) boleh mengakses semua jurusan.
 * - Admin Jurusan (role 1) hanya boleh mengakses data dengan jurusan yang sama.
 */
trait ScopesByJurusan
{
    protected function currentAdmin(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    protected function isSuperAdmin(): bool
    {
        return $this->currentAdmin()->isSuperAdmin();
    }

    /**
     * Pastikan admin boleh mengakses data dengan jurusan tertentu.
     */
    protected function authorizeJurusan(?string $jurusan): void
    {
        $user = $this->currentAdmin();

        if ($user->isSuperAdmin()) {
            return;
        }

        abort_unless(
            $user->isAdmin() && $user->jurusan !== null && $jurusan === $user->jurusan,
            403,
            'Anda hanya dapat mengelola data jurusan Anda sendiri.'
        );
    }

    /**
     * Batasi query berdasarkan jurusan admin (Super Admin tidak dibatasi).
     */
    protected function scopeJurusan($query, string $column = 'jurusan')
    {
        $user = $this->currentAdmin();

        if ($user->isSuperAdmin()) {
            return $query;
        }

        return $query->where($column, $user->jurusan);
    }
}
