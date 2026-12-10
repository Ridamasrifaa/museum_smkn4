<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Bug10UploadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat konten JPEG nyata (dengan pattern) untuk diuji kompresinya.
     */
    private function makeJpeg(int $width = 1200, int $height = 1200, int $quality = 100): string
    {
        $img = imagecreatetruecolor($width, $height);

        for ($y = 0; $y < $height; $y += 30) {
            $color = imagecolorallocate($img, ($y * 3) % 256, 90, 180);
            imagefilledrectangle($img, 0, $y, $width, $y + 30, $color);
        }

        ob_start();
        imagejpeg($img, null, $quality);
        $binary = ob_get_clean();
        imagedestroy($img);

        return $binary;
    }

    public function test_upload_avatar_profil_berhasil_dikompres_tanpa_error(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['jurusan' => 'PPLG', 'role' => 2]);

        // Sebelum fix: "Call to undefined function imagecreatefromstring()" (GD tidak aktif)
        $response = $this->actingAs($user)->put(route('siswa.profil.update'), [
            'name'   => $user->name,
            'avatar' => UploadedFile::fake()->createWithContent('foto.jpg', $this->makeJpeg()),
        ]);

        $response->assertRedirect(route('siswa.profil'));

        $user->refresh();
        $this->assertNotNull($user->avatar, 'Avatar wajib tersimpan setelah upload.');

        $path = str_replace('/storage/', '', $user->avatar);
        Storage::disk('public')->assertExists($path);
        $this->assertStringEndsWith('.jpg', $path, 'Hasil kompresi avatar selalu berupa JPEG.');

        $size = Storage::disk('public')->size($path);
        $this->assertLessThanOrEqual(50 * 1024, $size, 'Avatar hasil kompresi harus <= 50 KB.');
    }

    public function test_upload_karya_tkj_dengan_foto_berhasil_dikompres(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['jurusan' => 'TKJ', 'role' => 2]);

        $response = $this->actingAs($user)->post('/siswa/upload', [
            'title'            => 'Perancangan Topologi Jaringan Fiber Optic',
            'description'      => 'Deskripsi topologi uji Bug 10.',
            'technology_stack' => 'Mikrotik RouterOS, Cisco Packet Tracer',
            'file_path'        => UploadedFile::fake()->createWithContent('topologi.jpg', $this->makeJpeg(1600, 900)),
        ]);

        $response->assertRedirect('/siswa/upload');
        $response->assertSessionHas('success');

        $project = Project::where('user_id', $user->id)->first();
        $this->assertNotNull($project, 'Karya TKJ wajib tersimpan.');
        $this->assertSame('TKJ', $project->jurusan);
        $this->assertNotNull($project->file_path, 'Foto karya wajib tersimpan.');
        $this->assertSame('image/jpeg', $project->file_type);

        Storage::disk('public')->assertExists($project->file_path);
        $size = Storage::disk('public')->size($project->file_path);
        $this->assertLessThanOrEqual(45 * 1024, $size, 'Foto karya hasil kompresi harus <= 45 KB.');
    }

    public function test_halaman_upload_tidak_menampilkan_nomor_whatsapp_untuk_tkj_dan_tsm(): void
    {
        foreach (['TKJ', 'TSM'] as $jurusan) {
            $user = User::factory()->create(['jurusan' => $jurusan, 'role' => 2]);

            $response = $this->actingAs($user)->get('/siswa/upload');

            $response->assertOk();
            $response->assertDontSee('Nomor WhatsApp');
            $response->assertDontSee('Nomor WhatsApp kamu belum diisi');
            $response->assertDontSee('wa.me');
        }
    }
}
