<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Update 8 siswa:
 * - Kotak kelas alumni berubah menjadi "Alumni Kelas XII ...".
 * - Hapus siswa di halaman admin memakai modal pop-up, bukan confirm bawaan browser.
 */
class Update8SiswaTest extends TestCase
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
            'title'       => 'Karya Alumni Update 8',
            'description' => 'Deskripsi karya alumni.',
            'jurusan'     => $owner->jurusan ?? 'PPLG',
            'status'      => 'approved',
        ]);
    }

    public function test_profil_alumni_mengganti_kotak_kelas_menjadi_label_alumni(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $siswa = $this->user(2, [
            'jurusan' => 'PPLG',
            'kelas'   => 'XII PPLG 2',
        ]);
        $this->project($siswa);

        $this->actingAs($admin)
            ->delete('/admin/siswa/' . $siswa->id)
            ->assertRedirect();

        $this->get('/u/' . $siswa->id)
            ->assertOk()
            ->assertSee('Alumni Kelas XII PPLG 2');

        // Data kelas di kartu karya juga memakai label alumni agar modal konsisten.
        $this->get('/karya')
            ->assertOk()
            ->assertSee('data-kelas="Alumni Kelas XII PPLG 2"', false);
    }

    public function test_siswa_aktif_tetap_menampilkan_kelas_tanpa_label_alumni(): void
    {
        $siswa = $this->user(2, [
            'jurusan' => 'PPLG',
            'kelas'   => 'XI PPLG 1',
        ]);

        $this->get('/u/' . $siswa->id)
            ->assertOk()
            ->assertSee('XI PPLG 1')
            ->assertDontSee('Alumni Kelas');
    }

    public function test_halaman_admin_memakai_modal_pop_up_untuk_meluluskan_siswa(): void
    {
        $admin = $this->user(1, ['jurusan' => 'PPLG']);
        $this->user(2, ['jurusan' => 'PPLG', 'name' => 'Siswa Modal', 'kelas' => 'XII PPLG 2']);

        $this->actingAs($admin)
            ->get('/admin/siswa')
            ->assertOk()
            ->assertSee('id="deleteSiswaModal"', false)
            ->assertSee('openDeleteSiswaModal(this)')
            ->assertSee('Ya, Luluskan')
            ->assertSee('Angkatan dicatat otomatis:')
            ->assertSee('karya dan profilnya tetap tersimpan sebagai alumni')
            ->assertDontSee("confirm('Hapus akun siswa ini", false);
    }
}
