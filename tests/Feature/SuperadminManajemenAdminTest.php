<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperadminManajemenAdminTest extends TestCase
{
    use RefreshDatabase;

    private function superadmin(): User
    {
        return User::factory()->create([
            'jurusan' => 'PPLG',
            'role'    => 0,
        ]);
    }

    private function adminBiasa(): User
    {
        return User::factory()->create([
            'jurusan' => 'PPLG',
            'role'    => 1,
        ]);
    }

    public function test_halaman_manajemen_admin_ditolak_untuk_selain_superadmin(): void
    {
        $this->actingAs($this->adminBiasa())
            ->get('/superadmin/manajemen-admin')
            ->assertForbidden();
    }

    public function test_superadmin_bisa_membuka_halaman_manajemen_admin(): void
    {
        $response = $this->actingAs($this->superadmin())->get('/superadmin/manajemen-admin');

        $response->assertOk();
        $response->assertSee('Daftar Akun Admin');
        $response->assertSee('Cari Admin');
        $response->assertSee('Catatan Untuk Role');
        $response->assertSee('openCreateModal()');
    }

    public function test_layout_memakai_komponen_kartu_dan_tombol_yang_konsisten(): void
    {
        $html = $this->actingAs($this->superadmin())
            ->get('/superadmin/manajemen-admin')
            ->assertOk()
            ->getContent();

        // Komponen CSS dipakai, bukan kelas tombol lepas-lepas
        $this->assertStringContainsString('class="sa-card', $html);
        $this->assertStringContainsString('class="sa-btn', $html);
        $this->assertStringContainsString('sa-input', $html);

        // @stack('styles') di layout harus benar-benar me-render CSS komponen
        $this->assertStringContainsString('.sa-btn {', $html);
        $this->assertStringContainsString('.sa-badge {', $html);

        // Markup berulang diekstrak ke partial (badge & aksi)
        $this->assertStringContainsString('sa-badge', $html);
        $this->assertStringContainsString('sa-btn sa-btn-sm', $html);

        // Tidak ada lagi gaya tombol lama yang tidak seragam
        $this->assertStringNotContainsString('shadow-[4px_4px_0px_0px_#000] hover:translate-x-[2px]', $html);
        $this->assertStringNotContainsString('md:shadow-none md:rounded-none', $html);
    }

    public function test_tombol_aksi_edit_dan_hapus_terpasang_untuk_setiap_admin(): void
    {
        User::factory()->create(['name' => 'Ketua Admin', 'email' => 'ketua@example.test', 'role' => 0]);

        $html = $this->actingAs($this->superadmin())
            ->get('/superadmin/manajemen-admin')
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('data-action="edit"', $html);
        $this->assertStringContainsString('data-action="delete"', $html);
        $this->assertStringContainsString('id="deleteForm-', $html);
        $this->assertStringContainsString('Ketua Admin', $html);
        $this->assertStringContainsString('Super Admin', $html);
    }
}
