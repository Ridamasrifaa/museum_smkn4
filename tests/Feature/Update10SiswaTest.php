<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Update 10 siswa:
 * - Soft delete akun alumni tetap dipertahankan.
 * - Label "Tahun" pada modal diganti menjadi "Dikirim".
 * - Tanggal memakai format tanggal, nama bulan, dan tahun.
 * - Perubahan konsisten di beranda, halaman karya, detail karya, dan profil siswa.
 */
class Update10SiswaTest extends TestCase
{
    use RefreshDatabase;

    private function user(int $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
        ], $attributes));
    }

    private function project(User $owner, array $attributes = []): Project
    {
        return Project::create(array_merge([
            'user_id'     => $owner->id,
            'title'       => 'Karya Update 10',
            'description' => 'Deskripsi karya Update 10.',
            'jurusan'     => $owner->jurusan ?? 'PPLG',
            'status'      => 'approved',
            'created_at'  => '2026-12-13 10:00:00',
            'updated_at'  => '2026-12-13 10:00:00',
        ], $attributes));
    }

    public function test_modal_beranda_memakai_label_dikirim_dan_tanggal_lengkap(): void
    {
        $siswa = $this->user(2, ['jurusan' => 'PPLG']);
        $project = $this->project($siswa);

        $response = $this->get('/')->assertOk();
        $html = $response->getContent();
        $expected = $project->created_at->translatedFormat('d F Y');

        $this->assertStringContainsString('Dikirim', $html);
        $this->assertStringContainsString('id="modalDikirim"', $html);
        $this->assertStringContainsString('data-dikirim="' . $expected . '"', $html);
        $this->assertStringNotContainsString('data-tahun=', $html);
        $this->assertStringNotContainsString('id="modalTahun"', $html);
    }

    public function test_modal_halaman_karya_memakai_label_dikirim_dan_tanggal_lengkap(): void
    {
        $siswa = $this->user(2, ['jurusan' => 'PPLG']);
        $project = $this->project($siswa);

        $response = $this->get('/karya')->assertOk();
        $html = $response->getContent();
        $expected = $project->created_at->translatedFormat('d F Y');

        $this->assertStringContainsString('Dikirim', $html);
        $this->assertStringContainsString('id="modalDikirim"', $html);
        $this->assertStringContainsString('data-dikirim="' . $expected . '"', $html);
        $this->assertStringContainsString('d.dikirim', $html);
        $this->assertStringNotContainsString('data-tahun=', $html);
        $this->assertStringNotContainsString('modalTahun', $html);
    }

    public function test_detail_karya_menampilkan_label_dikirim_dan_tanggal_lengkap(): void
    {
        $siswa = $this->user(2, ['jurusan' => 'PPLG']);
        $project = $this->project($siswa);

        $response = $this->get('/project/' . $project->id)->assertOk();
        $expected = $project->created_at->translatedFormat('d F Y');

        $response->assertSee('Dikirim');
        $response->assertSee($expected);
        $response->assertDontSee('data-tahun=', false);
    }

    public function test_modal_profil_siswa_memakai_label_dikirim_dan_tanggal_lengkap(): void
    {
        $siswa = $this->user(2, ['jurusan' => 'PPLG']);
        $project = $this->project($siswa);

        $response = $this->actingAs($siswa)->get('/siswa/profil')->assertOk();
        $html = $response->getContent();
        $expected = $project->created_at->translatedFormat('d F Y');

        $this->assertStringContainsString('Dikirim', $html);
        $this->assertStringContainsString('id="profilModalDikirim"', $html);
        $this->assertStringContainsString('data-dikirim="' . $expected . '"', $html);
        $this->assertStringContainsString("d.dikirim", $html);
        $this->assertStringNotContainsString('data-tahun=', $html);
        $this->assertStringNotContainsString('profilModalTahun', $html);
    }

    public function test_soft_delete_akun_alumni_tetap_dipertahankan(): void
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
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
        $this->get('/u/' . $siswa->id)
            ->assertOk()
            ->assertSee('Siswa ini sudah lulus');
    }
}
