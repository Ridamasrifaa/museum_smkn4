<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\ScopesByJurusan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Services\MuseumCache;

class AdminSiswaController extends Controller
{
    use ScopesByJurusan;

    public function index(Request $request)
    {
        $search = $request->search;
        $admin = Auth::user();

        $query = User::where('role', 2)
            ->with('invitationCode')
            ->when(!$admin->isSuperAdmin(), function ($q) use ($admin) {
                $q->where('jurusan', $admin->jurusan);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('kelas', 'like', "%$search%");
                });
            });

        $totalSiswa = (clone $query)->count();

        $siswas = $query->latest()
            ->simplePaginate(10)
            ->withQueryString();

        return view('admin.siswa', compact('siswas', 'totalSiswa'));
    }

    public function update(Request $request, User $user)
    {
        // Endpoint ini hanya untuk data siswa, bukan admin/superadmin.
        abort_unless($user->isSiswa(), 404);

        // Admin Jurusan hanya boleh mengubah siswa jurusannya sendiri.
        $this->authorizeJurusan($user->jurusan);

        $request->validate([
            'name' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update([
            'name' => $request->name,
            'kelas' => $request->kelas,
            'email' => $request->email,
        ]);

        MuseumCache::flush('stat');

        return back()->with('success','Data siswa berhasil diubah.');
    }

    public function destroy(User $user)
    {
        // Endpoint ini hanya untuk data siswa, bukan admin/superadmin.
        abort_unless($user->isSiswa(), 404);

        // Admin Jurusan hanya boleh menghapus siswa jurusannya sendiri.
        $this->authorizeJurusan($user->jurusan);

        // Hanya siswa kelas XII yang boleh diluluskan. Akun kelas X/XI tidak dihapus.
        if (! $user->isKelasXII()) {
            return back()->with('error', 'Hanya siswa kelas XII yang dapat diluluskan.');
        }

        // Catat tahun angkatan otomatis (tahun sekarang dikurangi 3), lepaskan
        // email & Google ID agar bisa dipakai lagi untuk pendaftaran, lalu soft
        // delete akun. Karya dan profil tetap tersimpan sebagai alumni.
        $user->forceFill([
            'email'     => 'deleted.' . $user->id . '.' . Str::lower(Str::random(8)) . '@example.invalid',
            'google_id' => null,
            'angkatan'  => now()->year - 3,
        ])->save();

        $user->delete();

        MuseumCache::flush('stat');
        MuseumCache::flush('karya');

        return back()->with('success', 'Akun siswa berhasil diluluskan dengan angkatan ' . $user->angkatan . '. Karya dan profilnya tetap tersimpan sebagai alumni.');
    }
}
