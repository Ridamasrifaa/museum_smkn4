<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Update 13 + Diskusi 6 siswa:
 * - Admin & superadmin menghapus komentar siswa yang kasar, kapan pun dan tanpa
 *   harus menjadi pemilik komentar.
 * - Komentar beserta balasannya hilang untuk semua akun (hapus permanen).
 * - Siswa tetap hanya bisa menghapus komentar sendiri dalam batas 5 menit.
 */
class Update13CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    private function user(int $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function project(User $owner): Project
    {
        return Project::create([
            'user_id'     => $owner->id,
            'title'       => 'Karya Uji Moderasi Komentar',
            'description' => 'Deskripsi karya untuk pengujian hapus komentar.',
            'jurusan'     => 'PPLG',
            'status'      => 'approved',
        ]);
    }

    private function comment(Project $project, User $author, array $attributes = []): Comment
    {
        return $project->comments()->create(array_merge([
            'user_id' => $author->id,
            'body'    => 'Komentar uji coba.',
            'type'    => 'text',
        ], $attributes));
    }

    public function test_admin_bisa_menghapus_komentar_siswa_yang_sudah_lebih_dari_lima_menit(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $siswa);
        $comment->forceFill(['created_at' => now()->subMinutes(30)])->saveQuietly();

        $this->actingAs($admin)
            ->delete('/project/' . $project->id . '/comment/' . $comment->id)
            ->assertOk()
            ->assertJson(['success' => true, 'deleted_count' => 1]);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_superadmin_bisa_menghapus_komentar_siswa(): void
    {
        $superadmin = $this->user(0);
        $siswa = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $siswa);

        $this->actingAs($superadmin)
            ->delete('/project/' . $project->id . '/comment/' . $comment->id)
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_siswa_tidak_bisa_menghapus_komentar_milik_akun_lain(): void
    {
        $siswa = $this->user(2);
        $lain = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $lain);

        $this->actingAs($siswa)
            ->delete('/project/' . $project->id . '/comment/' . $comment->id)
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_siswa_masih_bisa_menghapus_komentar_sendiri_dalam_lima_menit(): void
    {
        $siswa = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $siswa);

        $this->actingAs($siswa)
            ->delete('/project/' . $project->id . '/comment/' . $comment->id)
            ->assertOk()
            ->assertJson(['success' => true, 'deleted_count' => 1]);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_siswa_tidak_bisa_menghapus_komentar_sendiri_setelah_lima_menit(): void
    {
        $siswa = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $siswa);
        $comment->forceFill(['created_at' => now()->subMinutes(10)])->saveQuietly();

        $this->actingAs($siswa)
            ->delete('/project/' . $project->id . '/comment/' . $comment->id)
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_tombol_hapus_tampil_untuk_admin_tidak_untuk_siswa_lain(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2);
        $pemilikKomentar = $this->user(2);
        $siswaLain = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $pemilikKomentar);
        $tombol = 'onclick="showDeleteCommentModal(' . $comment->id . ', this)"';

        $this->actingAs($admin)
            ->get('/project/' . $project->id)
            ->assertOk()
            ->assertSee($tombol, false);

        $this->actingAs($siswaLain)
            ->get('/project/' . $project->id)
            ->assertOk()
            ->assertDontSee($tombol, false);
    }

    public function test_menghapus_komentar_induk_menghapus_balasannya_juga(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2);
        $project = $this->project($siswa);
        $induk = $this->comment($project, $siswa);
        $balasan = $this->comment($project, $siswa, ['parent_id' => $induk->id]);

        $this->actingAs($admin)
            ->delete('/project/' . $project->id . '/comment/' . $induk->id)
            ->assertOk()
            ->assertJson(['success' => true, 'deleted_count' => 2]);

        $this->assertDatabaseMissing('comments', ['id' => $induk->id]);
        $this->assertDatabaseMissing('comments', ['id' => $balasan->id]);
    }

    public function test_komentar_yang_dihapus_tidak_lagi_tampil_di_halaman_detail(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2);
        $project = $this->project($siswa);
        $comment = $this->comment($project, $siswa, ['body' => 'Komentar kasar yang harus hilang']);

        $this->actingAs($admin)
            ->delete('/project/' . $project->id . '/comment/' . $comment->id)
            ->assertOk();

        $this->actingAs($siswa)
            ->get('/project/' . $project->id)
            ->assertOk()
            ->assertDontSee('Komentar kasar yang harus hilang');
    }
}
