<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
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

    public function test_news_index_supports_search_by_title_and_content(): void
    {
        $response = $this->get(route('news.index'));
        $response->assertOk();
        $response->assertSee('name="q"', false);

        // Pencarian judul
        $byTitle = $this->get(route('news.index', ['q' => 'Simposium']));
        $byTitle->assertOk();
        $byTitle->assertSee('Menampilkan 1 berita terbit');
        $byTitle->assertSee('LPPM Gelar Simposium Nasional Riset Terapan 2026');
        $byTitle->assertDontSee('Penerapan Irigasi Cerdas di Tiga Desa Mitra Pesisir');

        // Pencarian isi konten ("hortikultura" hanya ada di konten, bukan judul)
        $byContent = $this->get(route('news.index', ['q' => 'hortikultura']));
        $byContent->assertOk();
        $byContent->assertSee('Penerapan Irigasi Cerdas di Tiga Desa Mitra Pesisir');
        $byContent->assertDontSee('LPPM Gelar Simposium Nasional Riset Terapan 2026');

        // Case-insensitive
        $byLowercase = $this->get(route('news.index', ['q' => 'simposium']));
        $byLowercase->assertSee('LPPM Gelar Simposium Nasional Riset Terapan 2026');

        // Draf tidak ikut hasil pencarian
        $draftSearch = $this->get(route('news.index', ['q' => 'Laporan Tahunan']));
        $draftSearch->assertOk();
        $draftSearch->assertDontSee('Draf Rilis Laporan Tahunan LPPM');
    }

    public function test_news_index_search_shows_empty_state_and_preserves_query_on_pagination(): void
    {
        $empty = $this->get(route('news.index', ['q' => 'tidak-ada-kata-kunci-ini']));
        $empty->assertOk();
        $empty->assertSee('Tidak ada berita yang sesuai dengan pencarian');
        $empty->assertSee('Tampilkan Semua Berita');

        // Tambah 1 berita terbit agar pencarian "a" menghasilkan >6 item (2 halaman)
        Post::query()->create([
            'user_id' => User::query()->firstOrFail()->id,
            'type' => Post::TYPE_NEWS,
            'title' => 'Berita Tambahan Uji Pencarian',
            'slug' => 'berita-tambahan-uji-pencarian',
            'content' => 'Konten tambahan untuk pengujian pencarian berita publik.',
            'published_at' => '2026-12-01 09:00:00',
        ]);

        $filtered = $this->get(route('news.index', ['q' => 'a']));
        $filtered->assertOk();
        $filtered->assertSee('q=a&amp;page=2', false);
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
