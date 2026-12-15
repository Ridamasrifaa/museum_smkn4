<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Update 9 siswa:
 * - Hanya siswa kelas XII yang boleh diluluskan.
 * - Angkatan diisi otomatis dari tahun berjalan dikurangi 3.
 * - Profil alumni memakai satu badge gabungan kelas + angkatan.
 * - Foto profil tetap tersimpan dan tidak ada notifikasi email/web push.
 */
class Update9SiswaTest extends TestCase
{
    use RefreshDatabase;

    private function user(int $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
        ], $attributes));
    }

    private function project(User $owner): Project
    {
        return Project::create([
            'user_id'     => $owner->id,
            'title'       => 'Karya Alumni Update 9',
            'description' => 'Deskripsi karya alumni.',
            'jurusan'     => $owner->jurusan ?? 'PPLG',
            'status'      => 'approved',
        ]);
    }

    public function test_siswa_kelas_xii_diluluskan_dan_angkatan_diisi_tahun_sekarang_dikurangi_tiga(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $siswa = $this->user(2, [
            'jurusan' => 'PPLG',
            'kelas'   => 'XII PPLG 2',
        ]);
        $project = $this->project($siswa);

        $this->actingAs($admin)
            ->delete('/admin/siswa/' . $siswa->id)
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSoftDeleted('users', ['id' => $siswa->id]);
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'user_id' => $siswa->id]);

        $alumni = User::withTrashed()->find($siswa->id);
        $this->assertSame(now()->year - 3, (int) $alumni->angkatan);
    }

    public function test_profil_alumni_menampilkan_satu_badge_kelas_dan_angkatan(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $siswa = $this->user(2, [
            'name'    => 'Alumni XII',
            'jurusan' => 'PPLG',
            'kelas'   => 'XII PPLG 2',
        ]);

        $this->actingAs($admin)->delete('/admin/siswa/' . $siswa->id);

        $response = $this->get('/u/' . $siswa->id)->assertOk();

        $response->assertSee('Siswa ini sudah lulus');
        $response->assertSee('Alumni Kelas XII PPLG 2 Angkatan ' . (now()->year - 3));

        // Kelas dan angkatan digabung menjadi satu badge, bukan dua badge terpisah.
        $this->assertSame(1, substr_count($response->getContent(), 'Angkatan ' . (now()->year - 3)));
    }

    public function test_siswa_kelas_xi_tidak_bisa_diluluskan(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $siswa = $this->user(2, [
            'jurusan' => 'PPLG',
            'kelas'   => 'XI PPLG 1',
        ]);

        $this->actingAs($admin)
            ->delete('/admin/siswa/' . $siswa->id)
            ->assertRedirect()
            ->assertSessionHas('error', 'Hanya siswa kelas XII yang dapat diluluskan.');

        $this->assertNotSoftDeleted('users', ['id' => $siswa->id]);
        $this->assertNull($siswa->fresh()->angkatan);

        $this->get('/u/' . $siswa->id)
            ->assertOk()
            ->assertSee('XI PPLG 1')
            ->assertDontSee('Siswa ini sudah lulus');
    }

    public function test_foto_profil_tetap_tersimpan_setelah_diluluskan(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $siswa = $this->user(2, [
            'jurusan' => 'PPLG',
            'kelas'   => 'XII PPLG 2',
            'avatar'  => 'avatars/alumni.jpg',
        ]);

        $this->actingAs($admin)->delete('/admin/siswa/' . $siswa->id);

        $alumni = User::withTrashed()->find($siswa->id);
        $this->assertSame('avatars/alumni.jpg', $alumni->avatar);
    }

    public function test_tombol_luluskan_hanya_muncul_untuk_siswa_kelas_xii(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $xii = $this->user(2, [
            'jurusan' => 'PPLG',
            'name'    => 'Siswa XII',
            'kelas'   => 'XII PPLG 2',
        ]);
        $xi = $this->user(2, [
            'jurusan' => 'PPLG',
            'name'    => 'Siswa XI',
            'kelas'   => 'XI PPLG 1',
        ]);

        $this->actingAs($admin)
            ->get('/admin/siswa')
            ->assertOk()
            ->assertSee('data-delete-url="' . url('/admin/siswa/' . $xii->id) . '"', false)
            ->assertDontSee('data-delete-url="' . url('/admin/siswa/' . $xi->id) . '"', false)
            ->assertSee('Luluskan')
            ->assertSee('Hanya kelas XII');
    }
}
