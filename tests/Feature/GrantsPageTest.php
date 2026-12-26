<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrantsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_grants_index_renders_paginated_list_and_filters(): void
    {
        $response = $this->get(route('grants.index'));

        $response->assertOk();
        $response->assertSee('Info Hibah Penelitian &amp; Pengabdian', false);
        $response->assertSee('Menampilkan 9 program hibah');
        $response->assertSee('Halaman 1 dari 2');
        $response->assertSee('Asia/Makassar (WITA)');
        $response->assertSee('name="q"', false);
        $response->assertSee('name="category"', false);
        $response->assertSee('name="status"', false);

        // Halaman 2 memuat sisa item
        $page2 = $this->get(route('grants.index', ['page' => 2]));
        $page2->assertOk();
        $page2->assertSee('Halaman 2 dari 2');
    }

    public function test_grants_index_supports_search_category_and_status_filters(): void
    {
        $bySearch = $this->get(route('grants.index', ['q' => 'UMKM']));
        $bySearch->assertOk();
        $bySearch->assertSee('Hibah Pengabdian Pemberdayaan UMKM Daerah');
        $bySearch->assertDontSee('Hibah Penelitian Terapan Unggulan Perguruan Tinggi');

        $byCategory = $this->get(route('grants.index', ['category' => 'pengabdian']));
        $byCategory->assertOk();
        $byCategory->assertSee('Menampilkan 4 program hibah');
        $byCategory->assertSee('Hibah Pengabdian Pemberdayaan UMKM Daerah');
        $byCategory->assertDontSee('Hibah Riset Dosen Pemula Nasional');

        $byUpcoming = $this->get(route('grants.index', ['status' => 'Belum Dibuka']));
        $byUpcoming->assertOk();
        $byUpcoming->assertSee('Program Kemitraan Masyarakat Desa Binaan');
        $byUpcoming->assertSee('Mulai 1 Feb 2027');
        $byUpcoming->assertDontSee('Hibah Kolaborasi Riset Internasional Nusantara');

        $byOpen = $this->get(route('grants.index', ['status' => 'Dibuka']));
        $byOpen->assertOk();
        $byOpen->assertSee('Hibah Penelitian Terapan Unggulan Perguruan Tinggi');
        $byOpen->assertDontSee('Program Kemitraan Masyarakat Desa Binaan');

        $byClosed = $this->get(route('grants.index', ['status' => 'Ditutup']));
        $byClosed->assertOk();
        $byClosed->assertSee('Hibah Kolaborasi Riset Internasional Nusantara');
        $byClosed->assertDontSee('Hibah Penelitian Terapan Unggulan Perguruan Tinggi');

        // Kombinasi filter
        $combined = $this->get(route('grants.index', [
            'q' => 'Hibah',
            'category' => 'penelitian',
            'status' => 'Dibuka',
        ]));
        $combined->assertOk();
        $combined->assertSee('Hibah Penelitian Terapan Unggulan Perguruan Tinggi');
        $combined->assertDontSee('Hibah Pengabdian Pemberdayaan UMKM Daerah');
    }

    public function test_grants_index_shows_empty_state_and_preserves_filter_query_on_pagination(): void
    {
        $empty = $this->get(route('grants.index', ['q' => 'tidak-ada-kata-kunci-ini']));
        $empty->assertOk();
        $empty->assertSee('Tidak ada hibah yang sesuai dengan filter');
        $empty->assertSee('Tampilkan Semua Hibah');

        // Query terbawa di link pagination ketika hasil > 6
        $filtered = $this->get(route('grants.index', ['q' => 'a']));
        $filtered->assertOk();
        $filtered->assertSee('q=a&amp;page=2', false);

        // Filter tidak valid diabaikan tanpa error
        $invalid = $this->get(route('grants.index', ['category' => 'lainnya', 'status' => 'Acak']));
        $invalid->assertOk();
        $invalid->assertSee('Menampilkan 9 program hibah');
    }

    public function test_grant_detail_renders_open_grant_with_document_link(): void
    {
        $response = $this->get(route('grants.show', 'hibah-penelitian-terapan-unggulan-perguruan-tinggi'));

        $response->assertOk();
        $response->assertSee('Hibah Penelitian Terapan Unggulan Perguruan Tinggi');
        $response->assertSee('Kemendiktisaintek RI');
        $response->assertSee('Rp 120.000.000');
        $response->assertSee('1 Desember 2026 (WITA)');
        $response->assertSee('31 Januari 2027 (WITA)');
        $response->assertSee('Buka Dokumen Panduan');
        $response->assertSee('https://panduan.lppm.ac.id/hibah-terapan-2026', false);
        $response->assertSee('target="_blank"', false);
        $response->assertSee('rel="noopener noreferrer"', false);
        $response->assertSee('Kembali ke Daftar Hibah');
    }

    public function test_grant_detail_renders_upcoming_banner_and_handles_nullable_fields(): void
    {
        $response = $this->get(route('grants.show', 'hibah-inovasi-teknologi-tepat-guna'));

        $response->assertOk();
        $response->assertSee('Belum Dibuka');
        $response->assertSee('Pendaftaran belum dibuka, dijadwalkan mulai');
        $response->assertSee('10 Februari 2027');
        $response->assertSee('Plafon dana disesuaikan proposal');
        $response->assertDontSee('Buka Dokumen Panduan');
    }

    public function test_grant_detail_returns_404_for_unknown_slug(): void
    {
        $this->get(route('grants.show', 'slug-tidak-ditemukan'))->assertNotFound();
    }
}
