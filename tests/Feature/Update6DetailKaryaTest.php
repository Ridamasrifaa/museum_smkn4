<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Update6DetailKaryaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat 1 siswa + 1 admin reviewer + 1 project approved.
     *
     * @return array{0: User, 1: User, 2: Project}
     */
    private function buatProject(): array
    {
        $siswa = User::factory()->create(['jurusan' => 'PPLG', 'role' => 2]);

        $admin = User::factory()->create([
            'name'    => 'Admin PPLG',
            'role'    => 1,
            'jurusan' => 'PPLG',
        ]);

        $project = Project::create([
            'user_id'       => $siswa->id,
            'title'         => 'Karya Uji Coba',
            'description'   => 'Deskripsi karya untuk pengujian halaman detail karya siswa.',
            'jurusan'       => 'PPLG',
            'status'        => 'approved',
            'approval_note' => 'Karya bagus, lanjutkan.',
            'reviewed_by'   => $admin->id,
            'reviewed_at'   => now(),
        ]);

        return [$siswa, $admin, $project];
    }

    public function test_catatan_admin_dikirim_oleh_bukan_bentuk_bulat(): void
    {
        [$siswa, , $project] = $this->buatProject();

        $html = $this->actingAs($siswa)
            ->get('/siswa/karya/detail/' . $project->id)
            ->assertOk()
            ->getContent();

        // Nama admin pengirim tampil
        $this->assertStringContainsString('Dikirim oleh: Admin PPLG', $html);

        // Badge "Dikirim oleh" harus biasa (rounded-lg), BUKAN bulat (rounded-full)
        preg_match('/<span[^>]*>\s*Dikirim oleh:[^<]*<\/span>/s', $html, $m);
        $this->assertNotEmpty($m, 'Badge "Dikirim oleh" harus ada di catatan admin.');
        $this->assertStringNotContainsString('rounded-full', $m[0], 'Badge "Dikirim oleh" tidak boleh bulat.');
        $this->assertStringContainsString('rounded-lg', $m[0], 'Badge "Dikirim oleh" harus bentuk biasa (rounded-lg).');
    }

    public function test_text_halaman_detail_karya_siswa_rapi_di_mobile(): void
    {
        [$siswa, , $project] = $this->buatProject();

        $html = $this->actingAs($siswa)
            ->get('/siswa/karya/detail/' . $project->id)
            ->assertOk()
            ->getContent();

        // Tabel: font lebih kecil di HP, normal mulai >= sm
        $this->assertStringContainsString('class="w-full text-xs sm:text-sm text-left"', $html);

        // Sel tabel: padding & font kecil di HP, lebih lega di >= sm
        $this->assertStringContainsString('px-3 sm:px-6 py-3 sm:py-4', $html);
        $this->assertStringContainsString('text-xs sm:text-sm leading-snug', $html);

        // Kolom label tidak lagi menghabiskan 1/3 lebar di HP
        $this->assertStringContainsString('w-[38%] sm:w-1/3', $html);

        // Konten panjang aman dibungkus (tidak meluber horizontal)
        $this->assertStringContainsString('break-words', $html);

        // Judul halaman menyesuaikan ukuran di mobile
        $this->assertStringContainsString('text-lg sm:text-xl font-black', $html);
    }

    public function test_halaman_detail_karya_admin_juga_rapi_di_mobile(): void
    {
        [, $admin, $project] = $this->buatProject();

        $html = $this->actingAs($admin)
            ->get('/admin/karya/' . $project->id)
            ->assertOk()
            ->getContent();

        // Admin & superadmin memakai view yang sama, sudah responsif (text-xs sm:text-sm)
        $this->assertStringContainsString('text-xs sm:text-sm', $html);
        $this->assertStringContainsString('Direview oleh:', $html);
    }
}
