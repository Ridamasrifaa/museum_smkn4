<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Project extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'jurusan',
        'file_path',
        'file_type',
        'file_size',
        'guru_pengampu',
        'live_link',
        'github_link',
        'technology_stack',
        'status',
        'rejection_reason',
        'approval_note',
        'reviewed_by',
        'reviewed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * RELATIONSHIPS
     */

    /**
     * Get user (siswa) yang upload project ini
     */
    public function user()
    {
        // withTrashed() agar karya milik siswa yang sudah lulus (akunnya dihapus)
        // tetap bisa menampilkan nama & data pemiliknya.
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get category project ini
     */
   

    /**
     * Get admin yang review project ini
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * SCOPES
     */

    /**
     * Scope untuk ambil project yang pending (belum di-review)
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope untuk ambil project yang approved
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope untuk ambil project yang rejected
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope untuk ambil project dari user tertentu
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk ambil project dari jurusan tertentu
     */
    public function scopeByJurusan($query, $jurusan)
    {
        return $query->where('jurusan', $jurusan);
    }

    /**
     * Scope untuk ambil project dari guru tertentu
     */
    public function scopeByGuru($query, $guru)
    {
        return $query->where('guru_pengampu', $guru);
    }

    /**
     * HELPER METHODS
     */

    /**
     * Check apakah project sudah di-approve
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check apakah project masih pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check apakah project di-reject
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColor(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Warna badge sesuai jurusan (dipakai di beranda, karya, & profil).
     */
    public function getJurusanBadgeClassAttribute(): string
    {
        return match (strtoupper(trim($this->jurusan ?? ''))) {
            'PPLG' => 'bg-green-600 text-white',
            'DKV'  => 'bg-orange-500 text-white',
            'TOI'  => 'bg-gray-500 text-white',
            'TKJ'  => 'bg-blue-600 text-white',
            'TSM'  => 'bg-red-600 text-white',
            default => 'bg-yellow-300 text-zinc-900',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Review',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => 'Unknown',
        };
    }

    /**
     * Increment views count
     */
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    /**
     * Toggle likes
     */
    public function toggleLike()
    {
        if ($this->likes_count > 0) {
            $this->decrement('likes_count');
        } else {
            $this->increment('likes_count');
        }
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(ProjectLike::class);
    }
}