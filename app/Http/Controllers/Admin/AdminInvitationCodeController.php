<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\ScopesByJurusan;
use App\Models\InvitationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Services\MuseumCache;

class AdminInvitationCodeController extends Controller
{
    use ScopesByJurusan;

    public function index()
    {
        // Semua admin dapat melihat seluruh kode undangan agar tidak bentrok.
        // Tindakan edit/hapus tetap dibatasi per jurusan masing-masing.
        $codes = InvitationCode::query()
            ->latest()
            ->get();

        return view('admin.kode-undangan', compact('codes'));
    }

    public function create()
    {
        return redirect()->route('admin.kode-undangan.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:255|unique:invitation_codes,code',
            'kelas'       => 'required|string|max:255',
            'jurusan'     => 'required|in:PPLG,TKJ,DKV,TOI,TSM',
            'description' => 'nullable|string|max:255',
            'max_uses'    => 'required|integer|min:1',
            'is_active'   => 'nullable|boolean',
            'expires_at'  => 'nullable|date|after:today',
        ]);

        $validated['is_active']  = $request->boolean('is_active', true);
        $validated['used_count'] = 0;
        $validated['created_by'] = Auth::id();

        // Admin Jurusan hanya boleh membuat kode untuk jurusannya sendiri.
        if (! $this->isSuperAdmin()) {
            $jurusan = $this->currentAdmin()->jurusan;
            abort_if($jurusan === null, 403, 'Akun admin belum memiliki jurusan.');

            $validated['jurusan'] = $jurusan;
        }

        InvitationCode::create($validated);

        MuseumCache::flush('stat');

        return redirect()->route('admin.kode-undangan.index')
            ->with('success', 'Kode undangan berhasil ditambahkan.');
    }

    public function show(InvitationCode $kodeUndangan)
    {
        return redirect()->route('admin.kode-undangan.index');
    }

    public function edit(InvitationCode $kodeUndangan)
    {
        return redirect()->route('admin.kode-undangan.index');
    }

    public function update(Request $request, InvitationCode $kodeUndangan)
    {
        $this->authorizeJurusan($kodeUndangan->jurusan);

        $validated = $request->validate([
            'code' => [
                'required', 'string', 'max:255',
                Rule::unique('invitation_codes', 'code')->ignore($kodeUndangan->id)
            ],
            'kelas'       => 'required|string|max:255',
            'jurusan'     => 'required|in:PPLG,TKJ,DKV,TOI,TSM',
            'description' => 'nullable|string|max:255',
            'max_uses'    => 'required|integer|min:1',
            'is_active'   => 'nullable|boolean',
            'expires_at'  => 'nullable|date',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        // Admin Jurusan tidak boleh memindahkan kode ke jurusan lain.
        if (! $this->isSuperAdmin()) {
            $jurusan = $this->currentAdmin()->jurusan;
            abort_if($jurusan === null, 403, 'Akun admin belum memiliki jurusan.');

            $validated['jurusan'] = $jurusan;
        }

        $kodeUndangan->update($validated);

        MuseumCache::flush('stat');

        return redirect()->route('admin.kode-undangan.index')
            ->with('success', 'Kode undangan berhasil diperbarui.');
    }

    public function destroy(InvitationCode $kodeUndangan)
    {
        $this->authorizeJurusan($kodeUndangan->jurusan);

        $kodeUndangan->delete();

        MuseumCache::flush('stat');

        return redirect()->route('admin.kode-undangan.index')
            ->with('success', 'Kode undangan berhasil dihapus.');
    }
}