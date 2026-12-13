<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Project;
use App\Models\Article;
use App\Models\InvitationCode;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'instagram',
        'google_id',
        'kelas',
        'role',
        'jurusan',
        'bio',
        'angkatan',
        'phone_number',
        'status',
        'invitation_code_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'angkatan' => 'integer',
    ];

    // ====================== RELATIONSHIPS ======================

    public function invitationCode()
    {
        return $this->belongsTo(InvitationCode::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function reviewedProjects()
    {
        return $this->hasMany(Project::class, 'reviewed_by');
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    // ====================== HELPER METHODS ======================

    /**
     * Cek apakah Super Admin (role 0)
     */
    public function isSuperAdmin(): bool
    {
        return (int) $this->role === 0;
    }

    /**
     * Cek apakah Admin Jurusan (role 1)
     */
    public function isAdmin(): bool
    {
        return (int) $this->role === 1;
    }

    /**
     * Cek apakah Siswa (role 2)
     */
    public function isSiswa(): bool
    {
        return (int) $this->role === 2;
    }

    /**
     * Cek apakah siswa berada di kelas XII (mendukung penulisan "XII" dan "12").
     * Hanya siswa kelas XII yang boleh diluluskan.
     */
    public function isKelasXII(): bool
    {
        $kelas = strtoupper(trim((string) ($this->kelas ?? '')));

        return $kelas !== '' && (bool) preg_match('/^(XII|12)\b/', $kelas);
    }

    /**
     * Mengambil nama label role/jurusan secara dinamis
     */
    public function getRoleName(): string
    {
        if ($this->isSuperAdmin()) {
            return 'Super Admin';
        }

        if ($this->isAdmin()) {
            return 'Admin ' . ($this->jurusan ?? 'Jurusan');
        }

        return 'Siswa';
    }

    /**
     * Label kelas yang ditampilkan di profil.
     * Siswa yang sudah lulus (akun di-soft-delete) tetap menampilkan kelasnya
     * dengan penanda "Alumni Kelas ...", misalnya "Alumni Kelas XII PPLG 2".
     */
    public function getKelasLabelAttribute(): string
    {
        $kelas = trim((string) ($this->kelas ?? ''));

        if (! $this->trashed()) {
            return $kelas;
        }

        // Pastikan tingkat kelas alumni tertulis XII.
        if ($kelas === '') {
            $jurusan = strtoupper(trim((string) ($this->jurusan ?? '')));
            $kelas = 'XII' . ($jurusan !== '' ? ' ' . $jurusan : '');
        } elseif (preg_match('/^(X|XI|XII)\b/i', $kelas)) {
            $kelas = preg_replace('/^(X|XI|XII)\b/i', 'XII', $kelas) ?? $kelas;
        } else {
            $kelas = 'XII ' . $kelas;
        }

        return 'Alumni Kelas ' . $kelas;
    }

    /**
     * Satu badge gabungan kelas + angkatan untuk profil alumni, misalnya
     * "Alumni Kelas XII PPLG 2 Angkatan 2026". Siswa aktif tetap hanya
     * menampilkan kelasnya karena angkatan baru diisi saat diluluskan.
     */
    public function getKelasAngkatanLabelAttribute(): string
    {
        $label = $this->kelas_label;

        if ($this->trashed() && ! empty($this->angkatan)) {
            $label .= ' Angkatan ' . $this->angkatan;
        }

        return $label;
    }

    /**
     * Link wa.me dari nomor WhatsApp siswa, siap diklik.
     * Nomor dirapikan: hanya angka, awalan 0 diganti kode negara Indonesia (62).
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        if (empty($this->phone_number)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $this->phone_number);

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits !== '' ? 'https://wa.me/' . $digits : null;
    }
}