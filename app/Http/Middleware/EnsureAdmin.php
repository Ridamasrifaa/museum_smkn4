<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk route /admin/*.
 *
 * - Super Admin (role 0) dan Admin Jurusan (role 1) diizinkan masuk.
 * - Siswa (role 2) dan tamu diblokir 403.
 *
 * Pembatasan per-jurusan untuk Admin Jurusan dilakukan di masing-masing
 * controller (lihat trait ScopesByJurusan), bukan di middleware ini.
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array((int) $user->role, [0, 1], true)) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk admin.');
        }

        return $next($request);
    }
}
