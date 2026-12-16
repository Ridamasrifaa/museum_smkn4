<?php

namespace Tests\Feature;

use App\Models\InvitationCode;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regression test untuk perbaikan keamanan Critical & High (report.md).
 *
 * Fokus:
 * - C-01: siswa tidak boleh mengakses route /admin/*.
 * - H-06: admin jurusan hanya boleh mengelola data jurusannya, Super Admin semua.
 * - C-02: email unik & alur kode undangan Google tidak menggabungkan akun manual.
 * - H-01: modal karya tidak lagi memakai innerHTML untuk data pengguna.
 * - H-02: login dibatasi rate limit.
 * - H-04: akun Google tidak bisa mengatur password.
 */
class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function user(int $role, string $jurusan = 'PPLG', array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role'    => $role,
            'jurusan' => $jurusan,
        ], $attributes));
    }

    private function project(User $owner, string $jurusan, array $attributes = []): Project
    {
        return Project::create(array_merge([
            'user_id'     => $owner->id,
            'title'       => 'Karya Uji',
            'description' => 'Deskripsi karya uji.',
            'jurusan'     => $jurusan,
            'status'      => 'pending',
        ], $attributes));
    }

    private function invitation(string $code, string $jurusan = 'PPLG'): InvitationCode
    {
        return InvitationCode::create([
            'code'       => $code,
            'kelas'      => 'XII ' . $jurusan . ' 1',
            'jurusan'    => $jurusan,
            'max_uses'   => 10,
            'used_count' => 0,
            'is_active'  => true,
        ]);
    }

    // ==================== C-01: otorisasi route admin ====================

    public function test_siswa_diblokir_dari_seluruh_route_admin(): void
    {
        $siswa = $this->user(2);

        foreach ([
            '/admin/dashboard',
            '/admin/karya',
            '/admin/siswa',
            '/admin/kode-undangan',
            '/admin/kategori',
            '/admin/artikel',
            '/admin/profile',
        ] as $url) {
            $this->actingAs($siswa)->get($url)->assertForbidden();
        }
    }

    public function test_tamu_diarahkan_ke_login_dari_route_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_admin_dan_superadmin_boleh_membuka_dashboard_admin(): void
    {
        $this->actingAs($this->user(1))->get('/admin/dashboard')->assertOk();
        $this->actingAs($this->user(0))->get('/admin/dashboard')->assertOk();
    }

    // ==================== H-06: pembatasan jurusan ====================

    public function test_admin_jurusan_tidak_bisa_mengakses_karya_jurusan_lain(): void
    {
        $admin = $this->user(1, 'PPLG');
        $project = $this->project($this->user(2, 'TKJ'), 'TKJ');

        $this->actingAs($admin)->get('/admin/karya/' . $project->id)->assertForbidden();
        $this->actingAs($admin)
            ->put('/admin/karya/' . $project->id . '/update-status', ['status' => 'approved'])
            ->assertForbidden();
        $this->actingAs($admin)->delete('/admin/karya/' . $project->id)->assertForbidden();

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'status' => 'pending']);
    }

    public function test_admin_jurusan_bisa_mengakses_karya_jurusannya_sendiri(): void
    {
        $admin = $this->user(1, 'PPLG');
        $project = $this->project($this->user(2, 'PPLG'), 'PPLG');

        $this->actingAs($admin)->get('/admin/karya/' . $project->id)->assertOk();
    }

    public function test_superadmin_tetap_bisa_mengakses_karya_semua_jurusan(): void
    {
        $superadmin = $this->user(0);
        $project = $this->project($this->user(2, 'TKJ'), 'TKJ');

        $this->actingAs($superadmin)->get('/admin/karya/' . $project->id)->assertOk();
        $this->actingAs($superadmin)
            ->put('/admin/karya/' . $project->id . '/update-status', ['status' => 'approved'])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'status' => 'approved']);
    }

    public function test_admin_tidak_bisa_mengubah_atau_menghapus_admin_lain_lewat_route_siswa(): void
    {
        $admin = $this->user(1, 'PPLG');
        $superadmin = $this->user(0, 'PPLG', ['name' => 'Super Asli']);

        $this->actingAs($admin)
            ->put('/admin/siswa/' . $superadmin->id . '/update', [
                'name'  => 'Diambil Alih',
                'kelas' => 'XII PPLG 1',
                'email' => 'diambil@example.test',
            ])
            ->assertNotFound();

        $this->actingAs($admin)->delete('/admin/siswa/' . $superadmin->id)->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id'    => $superadmin->id,
            'name'  => 'Super Asli',
            'email' => $superadmin->email,
        ]);
    }

    public function test_admin_tidak_bisa_mengubah_siswa_jurusan_lain(): void
    {
        $admin = $this->user(1, 'PPLG');
        $siswa = $this->user(2, 'TKJ');

        $this->actingAs($admin)
            ->put('/admin/siswa/' . $siswa->id . '/update', [
                'name'  => 'Nama Baru',
                'kelas' => 'XII TKJ 1',
                'email' => $siswa->email,
            ])
            ->assertForbidden();
    }

    public function test_email_siswa_harus_unik_saat_admin_mengubah(): void
    {
        $admin = $this->user(1, 'PPLG');
        $siswaA = $this->user(2, 'PPLG', ['email' => 'a@example.test']);
        $this->user(2, 'PPLG', ['email' => 'b@example.test']);

        $this->actingAs($admin)
            ->put('/admin/siswa/' . $siswaA->id . '/update', [
                'name'  => 'Siswa A',
                'kelas' => 'XII PPLG 1',
                'email' => 'b@example.test',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_admin_jurusan_bisa_melihat_semua_kode_undangan_tapi_hanya_bisa_kelola_jurusannya(): void
    {
        $pplg = $this->invitation('PPLG-CODE', 'PPLG');
        $tkj = $this->invitation('TKJ-CODE', 'TKJ');

        $response = $this->actingAs($this->user(1, 'PPLG'))
            ->get('/admin/kode-undangan');

        $response->assertOk()
            ->assertSee('PPLG-CODE')
            ->assertSee('TKJ-CODE')
            ->assertSee(route('admin.kode-undangan.update', $pplg), false)
            ->assertDontSee(route('admin.kode-undangan.update', $tkj), false);
    }

    public function test_admin_jurusan_tidak_bisa_mengubah_kode_undangan_jurusan_lain(): void
    {
        $admin = $this->user(1, 'PPLG');
        $code = $this->invitation('TKJ-CODE', 'TKJ');

        $this->actingAs($admin)
            ->put('/admin/kode-undangan/' . $code->id, [
                'code'       => 'DIUBAH',
                'kelas'      => 'XII TKJ 1',
                'jurusan'    => 'TKJ',
                'max_uses'   => 10,
                'is_active'  => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('invitation_codes', ['id' => $code->id, 'code' => 'TKJ-CODE']);
    }

    // ==================== C-02: alur Google + kode undangan ====================

    public function test_siswa_baru_dari_google_bisa_daftar_lewat_kode_undangan(): void
    {
        $code = $this->invitation('TKJ-BARU', 'TKJ');

        $this->withSession(['google_user' => [
            'google_id' => 'google-baru-123',
            'name'      => 'Siswa Google',
            'email'     => 'google-baru@example.test',
            'avatar'    => 'https://example.test/avatar.png',
        ]])
            ->post('/auth/kode-undangan', ['kode_unik' => $code->code])
            ->assertRedirect('/siswa/dashboard');

        $user = User::where('email', 'google-baru@example.test')->first();

        $this->assertNotNull($user);
        $this->assertSame('google-baru-123', $user->google_id);
        $this->assertSame(2, (int) $user->role);
        $this->assertSame('TKJ', $user->jurusan);
        $this->assertNull($user->password);
    }

    public function test_email_manual_tidak_digabung_otomatis_dengan_google(): void
    {
        $this->user(2, 'PPLG', ['email' => 'bentrok@example.test']);
        $code = $this->invitation('PPLG-BARU', 'PPLG');

        $this->withSession(['google_user' => [
            'google_id' => 'google-bentrok-123',
            'name'      => 'Google Bentrok',
            'email'     => 'bentrok@example.test',
            'avatar'    => null,
        ]])
            ->post('/auth/kode-undangan', ['kode_unik' => $code->code])
            ->assertSessionHasErrors('kode_unik');

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseMissing('users', ['google_id' => 'google-bentrok-123']);
    }

    // ==================== H-04: akun Google tidak bisa atur password ====================

    public function test_akun_google_tidak_bisa_mengatur_password_di_profil_siswa(): void
    {
        $user = $this->user(2, 'PPLG', [
            'google_id' => 'google-siswa-123',
            'password'  => null,
        ]);

        $this->actingAs($user)
            ->put('/siswa/profil', [
                'name'                  => $user->name,
                'password'              => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('password');

        $this->assertNull($user->fresh()->password);
    }

    public function test_akun_google_tidak_bisa_mengatur_password_di_profil_admin(): void
    {
        $admin = $this->user(1, 'PPLG', [
            'google_id' => 'google-admin-123',
            'password'  => null,
        ]);

        $this->actingAs($admin)
            ->put('/admin/profile', [
                'name'                  => $admin->name,
                'email'                 => $admin->email,
                'password'              => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('password');

        $this->assertNull($admin->fresh()->password);
    }

    public function test_input_password_disembunyikan_untuk_akun_google(): void
    {
        $googleUser = $this->user(2, 'PPLG', [
            'google_id' => 'google-view-123',
            'password'  => null,
        ]);

        $this->actingAs($googleUser)
            ->get('/siswa/profil/edit')
            ->assertOk()
            ->assertDontSee('name="password"', false);

        $manualUser = $this->user(2, 'PPLG');

        $this->actingAs($manualUser)
            ->get('/siswa/profil/edit')
            ->assertOk()
            ->assertSee('name="password"', false);
    }

    // ==================== H-01: modal karya bebas innerHTML data pengguna ====================

    public function test_modal_karya_memakai_dom_api_dan_url_aman(): void
    {
        $view = file_get_contents(resource_path('views/karya.blade.php'));

        $this->assertStringContainsString('const safeUrl', $view);
        $this->assertStringContainsString('textContent', $view);

        // Pola lama yang menyisipkan data pengguna ke innerHTML harus hilang.
        $this->assertStringNotContainsString('actionContainer.innerHTML +=', $view);
        $this->assertStringNotContainsString('mediaPreview.innerHTML = `<img', $view);
        $this->assertStringNotContainsString('siswaContainer.innerHTML', $view);
        $this->assertStringNotContainsString('modalAvatar.innerHTML = `<img', $view);
    }

    public function test_judul_karya_berisi_html_tetap_di_escape_di_halaman_publik(): void
    {
        $this->project($this->user(2, 'PPLG'), 'PPLG', [
            'title'  => '<img src=x onerror=alert(1)>',
            'status' => 'approved',
        ]);

        $this->get('/karya')
            ->assertOk()
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    // ==================== H-02: rate limit login ====================

    public function test_login_dibatasi_setelah_lima_percobaan_gagal(): void
    {
        $email = 'rate-limit@example.test';

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email'    => $email,
                'password' => 'password-salah',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'email'    => $email,
            'password' => 'password-salah',
        ])->assertStatus(429);
    }
}
