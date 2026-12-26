<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_news_index_renders_published_news_and_hides_drafts(): void
    {
        $response = $this->get(route('news.index'));

        $response->assertOk();
        $response->assertSee('Berita LPPM');
        $response->assertSee('Menampilkan 6 berita terbit');
        $response->assertSee('LPPM Gelar Simposium Nasional Riset Terapan 2026');
        $response->assertSee('images/demo/berita_simposium.jpg', false);
        $response->assertDontSee('Draf Rilis Laporan Tahunan LPPM');
    }

    public function test_news_detail_renders_article_and_returns_404_for_draft_or_unknown_slug(): void
    {
        $response = $this->get(route('news.show', 'lppm-gelar-simposium-nasional-riset-terapan-2026'));

        $response->assertOk();
        $response->assertSee('LPPM Gelar Simposium Nasional Riset Terapan 2026');
        $response->assertSee('WITA');
        $response->assertSee('images/demo/berita_simposium.jpg', false);
        $response->assertSee('Kembali ke Daftar Berita');

        // Draf tidak boleh diakses publik
        $this->get(route('news.show', 'draf-rilis-laporan-tahunan-lppm'))->assertNotFound();
        // Slug salah tipe (pengumuman dibuka lewat route berita) mengembalikan 404
        $this->get(route('news.show', 'batas-akhir-unggah-laporan-kemajuan-hibah-internal-semester-ganjil'))->assertNotFound();
        // Slug tidak ada
        $this->get(route('news.show', 'berita-tidak-ada'))->assertNotFound();
    }

    public function test_announcements_index_renders_paginated_list(): void
    {
        $page1 = $this->get(route('announcements.index'));

        $page1->assertOk();
        $page1->assertSee('Pengumuman Resmi');
        $page1->assertSee('Menampilkan 6 pengumuman terbit');
        $page1->assertSee('Halaman 1 dari 2');
        $page1->assertSee('Batas Akhir Unggah Laporan Kemajuan Hibah Internal Semester Ganjil');
        $page1->assertSee('Baca selengkapnya');

        $page2 = $this->get(route('announcements.index', ['page' => 2]));
        $page2->assertOk();
        $page2->assertSee('Halaman 2 dari 2');
        $page2->assertSee('Jadwal Penyesuaian Layanan Administrasi LPPM Akhir Tahun');
    }

    public function test_announcement_detail_renders_content_and_handles_missing_slug(): void
    {
        $response = $this->get(route('announcements.show', 'batas-akhir-unggah-laporan-kemajuan-hibah-internal-semester-ganjil'));

        $response->assertOk();
        $response->assertSee('Batas Akhir Unggah Laporan Kemajuan Hibah Internal Semester Ganjil');
        $response->assertSee('Pengumuman');
        $response->assertSee('WITA');
        $response->assertSee('Kembali ke Daftar Pengumuman');

        // Slug berita tidak boleh diakses lewat route pengumuman
        $this->get(route('announcements.show', 'lppm-gelar-simposium-nasional-riset-terapan-2026'))->assertNotFound();
        $this->get(route('announcements.show', 'pengumuman-tidak-ada'))->assertNotFound();
    }
}
