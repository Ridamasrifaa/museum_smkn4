<?php

namespace Tests\Feature;

use App\Models\InvitationCode;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Update 7 siswa:
 * - Akun siswa yang lulus dihapus (tidak bisa login & emailnya bisa dipakai lagi),
 *   tetapi karya dan profilnya tetap tersimpan sebagai alumni.
 * - Badge jurusan di beranda & halaman karya memakai warna sesuai jurusan.
 */
class Update7SiswaTest extends TestCase
{
    use RefreshDatabase;

    private function user(int $role, string $jurusan = 'PPLG', array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role'    => $role,
            'jurusan' => $jurusan,
        ], $attributes));
    }

    private function project(User $owner, string $jurusan = 'PPLG'): Project
    {
        return Project::create([
            'user_id'     => $owner->id,
            'title'       => 'Karya Alumni ' . $jurusan,
            'description' => 'Deskripsi karya alumni.',
            'jurusan'     => $jurusan,
            'status'      => 'approved',
        ]);
    }

    private function invitation(string $code = 'ALUMNI-CODE', string $jurusan = 'PPLG'): InvitationCode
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

    public function test_admin_menghapus_siswa_tanpa_menghapus_karya_dan_profil(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2, 'PPLG', ['email' => 'lulus@example.test', 'kelas' => 'XII PPLG 2']);
        $project = $this->project($siswa);

        $this->actingAs($admin)
            ->delete('/admin/siswa/' . $siswa->id)
            ->assertRedirect();

        $this->assertSoftDeleted('users', ['id' => $siswa->id]);
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'user_id' => $siswa->id]);

        // Email asli dilepas agar bisa dipakai pendaftaran akun baru.
        $alumni = User::withTrashed()->find($siswa->id);
        $this->assertNotSame('lulus@example.test', $alumni->email);
        $this->assertNull($alumni->google_id);
        $this->assertSame(now()->year - 3, (int) $alumni->angkatan);

        // Daftar siswa aktif tidak lagi memuat alumni.
        $this->actingAs($admin)
            ->get('/admin/siswa')
            ->assertOk()
            ->assertDontSee('lulus@example.test');
    }

    public function test_email_siswa_yang_dihapus_bisa_dipakai_daftar_lagi(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2, 'PPLG', ['email' => 'daftar-ulang@example.test', 'kelas' => 'XII PPLG 2']);
        $this->project($siswa);
        $this->invitation('BARU-LAGI');

        $this->actingAs($admin)->delete('/admin/siswa/' . $siswa->id);

        $this->post('/register', [
            'name'      => 'Siswa Baru',
            'email'     => 'daftar-ulang@example.test',
            'password'  => 'rahasia123',
            'kode_unik' => 'BARU-LAGI',
        ])->assertRedirect('/siswa/dashboard');

        $baru = User::where('email', 'daftar-ulang@example.test')->first();

        $this->assertNotNull($baru);
        $this->assertSame(2, (int) $baru->role);
        $this->assertNotSame($siswa->id, $baru->id);
    }

    public function test_profil_alumni_menyatakan_sudah_lulus_dan_tetap_menampilkan_karya(): void
    {
        $admin = $this->user(1);
        $siswa = $this->user(2, 'PPLG', ['name' => 'Alumni PPLG', 'kelas' => 'XII PPLG 2']);
        $project = $this->project($siswa);

        $this->actingAs($admin)->delete('/admin/siswa/' . $siswa->id);

        $this->get('/u/' . $siswa->id)
            ->assertOk()
            ->assertSee('Siswa ini sudah lulus')
            ->assertSee('Alumni PPLG')
            ->assertSee($project->title);

        $this->get('/karya')
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee('Alumni PPLG');

        $this->get('/project/' . $project->id)
            ->assertOk()
            ->assertSee('Alumni PPLG');

        // Beranda juga tetap menampilkan karya alumni.
        $this->get('/')
            ->assertOk()
            ->assertSee($project->title);
    }

    public function test_badge_jurusan_memakai_warna_masing_masing(): void
    {
        $expected = [
            'PPLG' => 'bg-green-600 text-white',
            'DKV'  => 'bg-orange-500 text-white',
            'TOI'  => 'bg-gray-500 text-white',
            'TKJ'  => 'bg-blue-600 text-white',
            'TSM'  => 'bg-red-600 text-white',
        ];

        foreach ($expected as $jurusan => $class) {
            $project = new Project(['jurusan' => $jurusan]);
            $this->assertSame($class, $project->jurusan_badge_class, "Badge {$jurusan} tidak sesuai");
        }

        $this->assertSame(
            'bg-yellow-300 text-zinc-900',
            (new Project())->jurusan_badge_class
        );
    }

    public function test_halaman_karya_dan_beranda_memakai_data_badge_jurusan(): void
    {
        $siswa = $this->user(2, 'TKJ', ['name' => 'Siswa TKJ']);
        $this->project($siswa, 'TKJ');

        $this->get('/karya')
            ->assertOk()
            ->assertSee('data-badge="bg-blue-600 text-white"', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-badge="bg-blue-600 text-white"', false);
    }
}
