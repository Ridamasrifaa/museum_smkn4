<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaryaDetailTest extends TestCase
{
    use RefreshDatabase;

    private function buatProject(): Project
    {
        $user = User::factory()->create([
            'jurusan' => 'PPLG',
            'role'    => 2,
        ]);

        return Project::create([
            'user_id'     => $user->id,
            'title'       => 'Karya Uji Coba',
            'description' => 'Deskripsi karya untuk pengujian halaman detail.',
            'jurusan'     => 'PPLG',
            'status'      => 'approved',
        ]);
    }

    public function test_halaman_detail_karya_terbuka_tanpa_error(): void
    {
        $project = $this->buatProject();

        // Regresi Bug: halaman pernah mengembalikan 500 karena `{{ oldText }}`
        // dievaluasi PHP sebagai konstanta tak dikenal.
        $this->get('/project/' . $project->id)->assertOk();
    }

    public function test_halaman_detail_memuat_modal_komentar_dan_fungsinya(): void
    {
        $project = $this->buatProject();

        $response = $this->get('/project/' . $project->id);

        $response->assertOk();
        $response->assertSee('id="comment-modal"', false);
        $response->assertSee('onclick="openCommentModal()"', false);
        $response->assertSee('function openCommentModal()', false);
        $response->assertSee('function showEditCommentModal', false);
        $response->assertSee('function showDeleteCommentModal', false);
        $response->assertSee('function saveEditComment', false);
        $response->assertSee('function confirmDeleteComment', false);
    }

    public function test_skrip_komentar_beberapa_sintaks_yang_memecahkan_modal(): void
    {
        $project = $this->buatProject();
        $html    = $this->get('/project/' . $project->id)->assertOk()->getContent();

        // Blade tak boleh mengeksekusi `{{ oldText }}` di dalam script (500 error)
        $this->assertStringNotContainsString('{{ oldText }}', $html);
        $this->assertStringNotContainsString('Undefined constant', $html);

        // confirmDeleteComment memakai `await`, jadi wajib `async`
        // (kalau tidak, seluruh script gagal parse & tombol Komentar mati)
        $this->assertMatchesRegularExpression('/async function confirmDeleteComment\s*\(/', $html);
        $this->assertMatchesRegularExpression('/async function saveEditComment\s*\(/', $html);
    }
}
