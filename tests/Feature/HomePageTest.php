<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_renders_all_required_sections_and_layout(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        // Navbar & mobile menu Alpine.js
        $response->assertSee('x-data="{ open: false }"', false);
        $response->assertSee('aria-controls="mobile-nav-drawer"', false);
        $response->assertSee('Masuk Admin');
        $response->assertSee(route('login'), false);

        // Section wajib beranda sesuai PRD
        $response->assertSee('Mendorong Riset Unggulan');
        $response->assertSee('Sambutan Ketua LPPM');
        $response->assertSee('Info Hibah Terbaru');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman Terbaru');
        $response->assertSee('Visi LPPM');
        $response->assertSee('Misi LPPM');
        $response->assertSee('Program Studi');
        $response->assertSee('Fasilitas Riset &amp; Pengabdian', false);
        $response->assertSee('Asia/Makassar (WITA)');

        // Status hibah & gambar demo
        $response->assertSee('Dibuka');
        $response->assertSee('Belum Dibuka');
        $response->assertSee('Ditutup');
        $response->assertSee('images/demo/ketua_lppm.jpg', false);

        // Konten draf tidak tampil di publik
        $response->assertDontSee('Draf Rilis Laporan Tahunan LPPM');

        // Footer: tautan eksternal resmi SINTA & BIMA (Kemdiktisaintek)
        $response->assertSee('Sistem Informasi');
        $response->assertSee('https://sinta.kemdiktisaintek.go.id/', false);
        $response->assertSee('https://bima.kemdiktisaintek.go.id/', false);
        $response->assertSee('target="_blank"', false);
        $response->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_study_programs_and_facilities_have_no_detail_links(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/<h2[^>]*>\s*Program Studi\s*<\/h2>.*?<\/section>/s',
            $html
        );
        preg_match('/<section[^>]*>(?:(?!<\/section>).)*?<h2[^>]*>\s*Program Studi\s*<\/h2>.*?<\/section>/s', $html, $prodiSection);
        $this->assertNotEmpty($prodiSection);
        $this->assertStringNotContainsString('<a ', $prodiSection[0]);

        preg_match('/<section[^>]*>(?:(?!<\/section>).)*?<h2[^>]*>\s*Fasilitas Riset &amp; Pengabdian\s*<\/h2>.*?<\/section>/s', $html, $facilitySection);
        $this->assertNotEmpty($facilitySection);
        $this->assertStringNotContainsString('<a ', $facilitySection[0]);
    }
}
