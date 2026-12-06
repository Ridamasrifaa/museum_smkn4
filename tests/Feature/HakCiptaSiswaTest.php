<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HakCiptaSiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_hak_cipta_hanya_bisa_diakses_siswa_yang_login(): void
    {
        $this->get('/siswa/hak-cipta')->assertRedirect('/login');
    }

    public function test_siswa_bisa_membuka_halaman_hak_cipta_dan_melihat_dasar_hukumnya(): void
    {
        $user = User::factory()->create([
            'jurusan' => 'PPLG',
            'role' => 2,
        ]);

        $response = $this->actingAs($user)->get(route('siswa.hak-cipta'));

        $response->assertOk();
        $response->assertSee('Hak Cipta &amp; Karya: Apa yang Boleh dan Tidak Boleh', false);
        $response->assertSee('Yang TIDAK Bisa Dihaki Ciptakan');
        $response->assertSee('Pasal 41 huruf b');
        $response->assertSee('Program Komputer');
        $response->assertSee('Etika Karya &amp; Konsekuensinya', false);
        $response->assertSee('Pasal 7 ayat (3)');
        $response->assertSee('UU RI No. 28 Tahun 2014');
    }

    public function test_halaman_hak_cipta_tidak_memuat_materi_ekonomi_atau_komersial(): void
    {
        $user = User::factory()->create([
            'jurusan' => 'PPLG',
            'role' => 2,
        ]);

        $response = $this->actingAs($user)->get(route('siswa.hak-cipta'));

        $response->assertOk();
        $response->assertDontSee('hak ekonomi');
        $response->assertDontSee('komersial');
        $response->assertDontSee('Rp');
        $response->assertDontSee('denda');
        $response->assertDontSee('Pasal 113');
    }

    public function test_halaman_hak_cipta_menekankan_karya_sendiri_dan_tidak_memuat_uu_tentang_dagang(): void
    {
        $user = User::factory()->create([
            'jurusan' => 'PPLG',
            'role' => 2,
        ]);

        $response = $this->actingAs($user)->get(route('siswa.hak-cipta'));

        $response->assertOk();
        $response->assertSee('Wajib Karya Sendiri');
        $response->assertSee('karya sendiri');
        $response->assertSee('PPLG, TKJ, DKV, TOI, dan TSM');
        $response->assertSee('UU RI No. 28 Tahun 2014');
        $response->assertSee('UU RI No. 11 Tahun 2008');
        $response->assertDontSee('UU RI No. 13 Tahun 2016');
        $response->assertDontSee('UU RI No. 20 Tahun 2016');
        $response->assertDontSee('UU RI No. 31 Tahun 2000');
        $response->assertDontSee('UU RI No. 30 Tahun 2000');
        $response->assertDontSee('Rahasia Dagang');
        $response->assertDontSee('UU Merek');
        $response->assertDontSee('UU Paten');
        $response->assertDontSee('UU Desain Industri');
    }

    public function test_halaman_kirim_project_menautkan_panduan_hak_cipta(): void
    {
        $user = User::factory()->create([
            'jurusan' => 'PPLG',
            'role' => 2,
        ]);

        $response = $this->actingAs($user)->get('/siswa/upload');

        $response->assertOk();
        $response->assertSee(route('siswa.hak-cipta'), false);
        $response->assertSee('panduan Hak Cipta &amp; Undang-Undang terkait', false);
        $response->assertSee('karya asli saya sendiri');
        $response->assertSee('bukan plagiat');
    }
}
