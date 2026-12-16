<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BottomTabbarTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Assert dasar: tab bar bawah ada, panel "Lainnya" ada, slot maksimal 5.
     */
    private function assertTabBarWorks(string $html): void
    {
        $this->assertStringContainsString('id="bottomTabbar"', $html, 'Tab bar mobile (navbar bawah) harus ada.');
        $this->assertStringContainsString('id="tabMoreSheet"', $html, 'Panel "Lainnya" (drop ke atas) harus ada.');
        $this->assertStringContainsString('id="tabMoreBtn"', $html, 'Tombol "Lainnya" harus ada.');
        $this->assertStringContainsString('Lainnya', $html);

        // Maksimal 5 slot: 4 tab utama + 1 tombol Lainnya (hitung tag <a>/<button>, bukan string di JS)
        preg_match_all('/<(?:a|button)[^>]*data-tab-item/', $html, $slotMatches);
        $slotCount = count($slotMatches[0]);
        $this->assertSame(5, $slotCount, "Jumlah slot tab harus 5 (4 tab + Lainnya), terdapat $slotCount.");
        $this->assertLessThanOrEqual(5, $slotCount, 'Tab bar tidak boleh melebihi 5 menu.');
    }

    public function test_halaman_siswa_memakai_tab_bar_bawah_bukan_dropdown_mobile(): void
    {
        $user = User::factory()->create(['jurusan' => 'PPLG', 'role' => 2]);

        $response = $this->actingAs($user)->get('/siswa/dashboard');

        $response->assertOk();
        $this->assertTabBarWorks($response->getContent());

        // Dropdown hamburger lama sudah tidak dipakai
        $response->assertDontSee('id="mobileMenu"');
        $response->assertDontSee('toggleMobileMenu');

        // Sisa menu pindah ke panel "Lainnya"
        $response->assertSee('Hak Cipta');
        $response->assertSee('Lihat Karya Siswa lain');
        $response->assertSee('Logout');

        // Sidebar desktop tetap utuh
        $response->assertSee('My Karya Gue');
    }

    public function test_halaman_admin_memakai_tab_bar_bawah_bukan_dropdown_mobile(): void
    {
        $user = User::factory()->create(['role' => 1]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertOk();
        $this->assertTabBarWorks($response->getContent());

        // Dropdown hamburger lama sudah tidak dipakai
        $response->assertDontSee('id="mobileDropdown"');
        $response->assertDontSee('toggleMobileDropdown');

        // Sisa menu pindah ke panel "Lainnya"
        $response->assertSee('Artikel');
        $response->assertSee('Kode Unik');
        $response->assertSee('Profil Saya');
        $response->assertSee('Logout');

        // Sidebar desktop tetap utuh
        $response->assertSee('Dashboard');
    }

    public function test_halaman_superadmin_memakai_tab_bar_bawah_bukan_dropdown_mobile(): void
    {
        $user = User::factory()->create(['role' => 0]);

        $response = $this->actingAs($user)->get('/superadmin/dashboard');

        $response->assertOk();
        $this->assertTabBarWorks($response->getContent());

        // Panel fullscreen lama sudah tidak dipakai
        $response->assertDontSee('id="mobileNavPanel"');
        $response->assertDontSee('toggleMobileNav');

        // Sisa menu pindah ke panel "Lainnya"
        $response->assertSee('Kategori');
        $response->assertSee('Artikel');
        $response->assertSee('Kode Unik');
        $response->assertSee('Logout');

        // Sidebar desktop tetap utuh
        $response->assertSee('Manajemen Admin');
    }

    public function test_tab_bar_superadmin_juga_tampil_di_halaman_admin(): void
    {
        // Superadmin membuka halaman admin (/admin/*) — tab bar & menu Users tetap ada
        $user = User::factory()->create(['role' => 0]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertOk();
        $this->assertTabBarWorks($response->getContent());
        $response->assertSee('Users');
    }

    /**
     * Bug 12: icon harus benar-benar ter-render (ada isi <path>), bukan teks mentah.
     */
    private function assertIconsRendered(string $html): void
    {
        // Ambil hanya blok tab bar (sampai penutup </nav>) agar hitungan icon tidak tercampur SVG lain
        $start = strpos($html, 'id="bottomTabbar"');
        $this->assertNotFalse($start, 'Tab bar harus ada.');
        $end   = strpos($html, '</nav>', $start);
        $tabbar = substr($html, $start, $end !== false ? $end - $start : 8000);

        $svgCount  = substr_count($tabbar, '<svg');
        $pathCount = substr_count($tabbar, '<path d=');

        $this->assertGreaterThan(0, $svgCount, 'Tab bar harus punya icon <svg>.');
        $this->assertSame($svgCount, $pathCount, "Setiap <svg> harus berisi <path> (icon terisi), svg=$svgCount path=$pathCount.");
    }

    /**
     * Ganti navbar mobile: sliding pill (#tabPill) + setiap tab ada TEXT di bawah icon.
     */
    private function assertSlidingPillWithLabels(string $html): void
    {
        // Ada elemen sliding pill + logika JS menggesernya
        $this->assertStringContainsString('id="tabPill"', $html, 'Sliding pill (#tabPill) harus ada.');
        $this->assertStringContainsString('transition-all duration-300', $html, 'Pill harus punya animasi transisi (sliding).');
        $this->assertMatchesRegularExpression('/placePill\s*\(/', $html, 'JS harus menggeser pill ke tab aktif.');
        $this->assertStringContainsString('id="tabbarTrack"', $html, 'Wadah tab (track) harus ada.');

        // Ambil tiap elemen tab (<a>/<button> yang punya data-tab-item) lalu pastikan: ada icon (<svg>/<img>) DAN text label di bawahnya
        preg_match_all('/<(?:a|button)[^>]*data-tab-item[^>]*>.*?<\/(?:a|button)>/s', $html, $matches);
        $this->assertGreaterThanOrEqual(5, count($matches[0]), 'Minimal 5 tab (4 tab + Lainnya).');

        foreach ($matches[0] as $i => $tab) {
            $this->assertMatchesRegularExpression('/<svg|<img/', $tab, "Tab ke-" . ($i + 1) . " harus punya icon.");
            $this->assertMatchesRegularExpression('/<span[^>]*>\s*\S+[^<]*<\/span>/', $tab,
                "Tab ke-" . ($i + 1) . " harus punya text label di bawah icon.");
        }
    }

    public function test_ganti_navbar_mobile_sliding_pill_di_siswa(): void
    {
        $user = User::factory()->create(['jurusan' => 'PPLG', 'role' => 2]);
        $response = $this->actingAs($user)->get('/siswa/dashboard');

        $response->assertOk();
        $html = $response->getContent();
        $this->assertIconsRendered($html);
        $this->assertSlidingPillWithLabels($html);

        // Text tab (di bawah icon) harus tampil untuk tab utama siswa
        $response->assertSee('Dashboard');
        $response->assertSee('My Karya Gue');
        $response->assertSee('Kirim Project');
    }

    public function test_ganti_navbar_mobile_sliding_pill_di_admin(): void
    {
        $user = User::factory()->create(['role' => 1]);
        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertOk();
        $html = $response->getContent();
        $this->assertIconsRendered($html);
        $this->assertSlidingPillWithLabels($html);

        // Text tab (di bawah icon) harus tampil untuk tab utama admin
        $response->assertSee('Dashboard');
        $response->assertSee('Karya');
        $response->assertSee('Kategori');
    }

    public function test_ganti_navbar_mobile_sliding_pill_di_superadmin(): void
    {
        $user = User::factory()->create(['role' => 0]);
        $response = $this->actingAs($user)->get('/superadmin/dashboard');

        $response->assertOk();
        $html = $response->getContent();
        $this->assertIconsRendered($html);
        $this->assertSlidingPillWithLabels($html);

        // Text tab (di bawah icon) harus tampil untuk tab utama superadmin
        $response->assertSee('Dashboard');
        $response->assertSee('Manajemen Admin');
        $response->assertSee('Karya');

        // Tab Manajemen Admin memakai icon Flaticon (bukan heroicon cog)
        $this->assertMatchesRegularExpression(
            '/<a[^>]*href="[^"]*superadmin\/manajemen-admin[^"]*"[^>]*>.*?<img[^>]*account-management\.png.*?Manajemen Admin/s',
            $html,
            'Tab mobile Manajemen Admin harus memakai icon account-management dari Flaticon.'
        );
    }

    public function test_icon_manajemen_admin_superadmin_mengikuti_warna_tab_aktif(): void
    {
        $user = User::factory()->create(['role' => 0]);

        $response = $this->actingAs($user)->get('/superadmin/manajemen-admin');

        $response->assertOk();
        $html = $response->getContent();

        preg_match('/<a[^>]*href="[^"]*superadmin\/manajemen-admin[^"]*"[^>]*data-active[^>]*>(.*?)<\/a>/s', $html, $tab);
        $this->assertNotEmpty($tab[1] ?? null, 'Tab Manajemen Admin harus aktif di halamannya sendiri.');
        $this->assertStringContainsString('account-management.png', $tab[1]);
        $this->assertMatchesRegularExpression(
            '/<img[^>]*class="[^"]*\binvert\b[^"]*"/',
            $tab[1],
            'Icon gambar aktif harus dibalik warnanya supaya putih seperti icon tab lainnya.'
        );
    }

    public function test_sliding_pill_menandai_tab_aktif_di_ketiga_halaman(): void
    {
        $cases = [
            ['role' => 2, 'url' => '/siswa/dashboard'],
            ['role' => 1, 'url' => '/admin/dashboard'],
            ['role' => 0, 'url' => '/superadmin/dashboard'],
        ];

        foreach ($cases as $case) {
            $user = User::factory()->create(['role' => $case['role']]);
            $html = $this->actingAs($user)->get($case['url'])->assertOk()->getContent();

            // Pill + tab aktif ditandai data-active (dipakai JS utk menempatkan pill)
            $this->assertStringContainsString('id="tabPill"', $html);
            $this->assertMatchesRegularExpression(
                '/<(?:a|button)[^>]*data-tab-item[^>]*data-active[^>]*>/',
                $html,
                'Harus ada tab bertanda data-active (tab aktif) di ' . $case['url']
            );
        }
    }
}
