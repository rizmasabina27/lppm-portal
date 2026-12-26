<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Grant;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DummyPortalData;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->editor = User::query()->where('role', User::ROLE_EDITOR)->firstOrFail();
    }

    public function test_no_public_registration_route_exists(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'password' => 'password123',
        ])->assertNotFound();
    }

    public function test_guests_are_redirected_to_login_on_all_admin_pages(): void
    {
        $grant = Grant::query()->firstOrFail();
        $post = Post::query()->firstOrFail();
        $prodi = StudyProgram::query()->firstOrFail();
        $facility = Facility::query()->firstOrFail();

        $urls = [
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.posts.create'),
            route('admin.posts.edit', $post),
            route('admin.grants.index'),
            route('admin.grants.create'),
            route('admin.grants.edit', $grant),
            route('admin.study-programs.index'),
            route('admin.study-programs.edit', $prodi),
            route('admin.facilities.index'),
            route('admin.facilities.edit', $facility),
            route('admin.settings.edit'),
            route('admin.users.index'),
            route('admin.users.edit', $this->admin),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_login_and_logout_and_invalid_role_is_forbidden(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Panel Admin')
            ->assertDontSee('Daftar Akun');

        $this->post(route('login.attempt'), [
            'email' => $this->admin->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.attempt'), [
            'email' => $this->admin->email,
            'password' => env('LPPM_ADMIN_PASSWORD', 'password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        // User dengan role tidak valid ditolak 403
        $invalidUser = User::factory()->create(['role' => 'tamu']);
        $this->actingAs($invalidUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_login_throttle_blocks_after_five_failed_attempts_and_recovers_after_a_minute(): void
    {
        RateLimiter::clear('login:'.mb_strtolower($this->admin->email).'|127.0.0.1');

        // 5 percobaan gagal masih diproses sebagai kegagalan login biasa
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.attempt'), [
                'email' => $this->admin->email,
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        // Percobaan ke-6 ditolak throttle, sekalipun password benar
        $blocked = $this->post(route('login.attempt'), [
            'email' => $this->admin->email,
            'password' => env('LPPM_ADMIN_PASSWORD', 'password'),
        ]);
        $blocked->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );
        $this->assertGuest();

        // Setelah 60 detik, login kembali dapat dilakukan
        $this->travel(61)->seconds();
        $this->post(route('login.attempt'), [
            'email' => $this->admin->email,
            'password' => env('LPPM_ADMIN_PASSWORD', 'password'),
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_successful_login_clears_login_throttle_counter(): void
    {
        RateLimiter::clear('login:'.mb_strtolower($this->admin->email).'|127.0.0.1');

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this->post(route('login.attempt'), [
                'email' => $this->admin->email,
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.attempt'), [
            'email' => $this->admin->email,
            'password' => env('LPPM_ADMIN_PASSWORD', 'password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('home'));

        // Counter ter-reset: 5 kegagalan baru tetap berupa pesan login biasa, bukan throttle
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.attempt'), [
                'email' => $this->admin->email,
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
            $this->assertSame(
                'Email atau password tidak sesuai.',
                session('errors')->first('email')
            );
        }
    }

    public function test_editor_login_redirects_to_admin_dashboard(): void
    {
        $this->post(route('login.attempt'), [
            'email' => $this->editor->email,
            'password' => env('LPPM_EDITOR_PASSWORD', 'password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->editor);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_editor_is_forbidden_on_admin_only_modules(): void
    {
        $prodi = StudyProgram::query()->firstOrFail();
        $facility = Facility::query()->firstOrFail();

        $this->actingAs($this->editor);

        // Dashboard diizinkan untuk Editor
        $this->get(route('admin.dashboard'))->assertOk();

        // Program Studi
        $this->get(route('admin.study-programs.index'))->assertForbidden();
        $this->post(route('admin.study-programs.store'), ['name' => 'Prodi Baru', 'level' => 'S1'])->assertForbidden();
        $this->get(route('admin.study-programs.edit', $prodi))->assertForbidden();
        $this->put(route('admin.study-programs.update', $prodi), ['name' => 'Ubah', 'level' => 'S1'])->assertForbidden();
        $this->delete(route('admin.study-programs.destroy', $prodi))->assertForbidden();

        // Fasilitas
        $this->get(route('admin.facilities.index'))->assertForbidden();
        $this->post(route('admin.facilities.store'), ['name' => 'Lab Baru'])->assertForbidden();
        $this->get(route('admin.facilities.edit', $facility))->assertForbidden();
        $this->put(route('admin.facilities.update', $facility), ['name' => 'Ubah Lab'])->assertForbidden();
        $this->delete(route('admin.facilities.destroy', $facility))->assertForbidden();

        // Profil / Pengaturan
        $this->get(route('admin.settings.edit'))->assertForbidden();
        $this->put(route('admin.settings.update'), ['visi' => 'Visi baru'])->assertForbidden();

        // Manajemen Pengguna
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->post(route('admin.users.store'), [
            'name' => 'User Baru',
            'email' => 'userbaru@lppm.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->delete(route('admin.users.destroy', $this->admin))->assertForbidden();
    }

    public function test_editor_can_update_and_delete_other_users_grants_and_posts(): void
    {
        $adminGrant = Grant::query()->create([
            'user_id' => $this->admin->id,
            'title' => 'Hibah Milik Admin',
            'slug' => 'hibah-milik-admin',
            'category' => 'penelitian',
            'provider' => 'LPPM',
            'description' => 'Deskripsi awal',
            'open_date' => '2026-12-01',
            'close_date' => '2027-01-15',
        ]);

        $adminNews = Post::query()->create([
            'user_id' => $this->admin->id,
            'type' => Post::TYPE_NEWS,
            'title' => 'Berita Milik Admin',
            'slug' => 'berita-milik-admin',
            'content' => 'Isi berita awal',
            'published_at' => Carbon::now(DummyPortalData::TIMEZONE)->subDay(),
        ]);

        $adminAnnouncement = Post::query()->create([
            'user_id' => $this->admin->id,
            'type' => Post::TYPE_ANNOUNCEMENT,
            'title' => 'Pengumuman Milik Admin',
            'slug' => 'pengumuman-milik-admin',
            'content' => 'Isi pengumuman awal',
            'published_at' => Carbon::now(DummyPortalData::TIMEZONE)->subDay(),
        ]);

        $this->actingAs($this->editor);

        // Editor ubah & hapus hibah milik Admin
        $this->put(route('admin.grants.update', $adminGrant), [
            'title' => 'Hibah Diubah Editor',
            'category' => 'pengabdian',
            'provider' => 'LPPM',
            'description' => 'Deskripsi diperbarui oleh editor',
            'open_date' => '2026-12-01',
            'close_date' => '2027-01-20',
        ])->assertRedirect(route('admin.grants.index'));

        $this->assertDatabaseHas('grants', ['id' => $adminGrant->id, 'title' => 'Hibah Diubah Editor']);
        $this->delete(route('admin.grants.destroy', $adminGrant))->assertRedirect(route('admin.grants.index'));
        $this->assertDatabaseMissing('grants', ['id' => $adminGrant->id]);

        // Editor ubah & hapus berita milik Admin
        $this->put(route('admin.posts.update', $adminNews), [
            'type' => 'berita',
            'title' => 'Berita Diubah Editor',
            'content' => 'Konten baru',
        ])->assertRedirect(route('admin.posts.index', ['type' => 'berita']));
        $this->assertDatabaseHas('posts', ['id' => $adminNews->id, 'title' => 'Berita Diubah Editor']);
        $this->delete(route('admin.posts.destroy', $adminNews))->assertRedirect(route('admin.posts.index', ['type' => 'berita']));
        $this->assertDatabaseMissing('posts', ['id' => $adminNews->id]);

        // Editor ubah & hapus pengumuman milik Admin
        $this->put(route('admin.posts.update', $adminAnnouncement), [
            'type' => 'pengumuman',
            'title' => 'Pengumuman Diubah Editor',
            'content' => 'Konten pengumuman baru',
        ])->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']));
        $this->assertDatabaseHas('posts', ['id' => $adminAnnouncement->id, 'title' => 'Pengumuman Diubah Editor']);
        $this->delete(route('admin.posts.destroy', $adminAnnouncement))->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']));
        $this->assertDatabaseMissing('posts', ['id' => $adminAnnouncement->id]);
    }

    public function test_admin_can_create_grant_and_invalid_dates_and_urls_are_rejected(): void
    {
        $this->actingAs($this->admin);

        // Hibah valid (termasuk 1 hari: open_date == close_date)
        $today = Carbon::today(DummyPortalData::TIMEZONE)->toDateString();
        $this->post(route('admin.grants.store'), [
            'title' => 'Hibah Kilat Satu Hari',
            'category' => 'penelitian',
            'provider' => 'LPPM',
            'description' => 'Deskripsi hibah satu hari.',
            'max_funding' => 25000000,
            'open_date' => $today,
            'close_date' => $today,
            'document_url' => 'https://panduan.lppm.ac.id/kilat',
        ])->assertRedirect(route('admin.grants.index'));

        $created = Grant::query()->where('title', 'Hibah Kilat Satu Hari')->firstOrFail();
        $this->assertSame('hibah-kilat-satu-hari', $created->slug);
        $this->assertSame(Grant::STATUS_OPEN, $created->status());

        // Slug otomatis diberi akhiran unik bila duplikat
        $this->post(route('admin.grants.store'), [
            'title' => 'Hibah Kilat Satu Hari',
            'category' => 'penelitian',
            'provider' => 'LPPM',
            'description' => 'Hibah duplikat judul.',
            'open_date' => $today,
            'close_date' => $today,
        ])->assertRedirect(route('admin.grants.index'));
        $this->assertDatabaseHas('grants', ['slug' => 'hibah-kilat-satu-hari-2']);

        // close_date < open_date ditolak saat TAMBAH
        $this->post(route('admin.grants.store'), [
            'title' => 'Hibah Tanggal Salah',
            'category' => 'penelitian',
            'provider' => 'LPPM',
            'description' => 'Tanggal tidak valid.',
            'open_date' => '2027-03-10',
            'close_date' => '2027-03-01',
        ])->assertSessionHasErrors('close_date');

        // close_date < open_date ditolak saat UBAH
        $this->put(route('admin.grants.update', $created), [
            'title' => 'Hibah Kilat Satu Hari',
            'category' => 'penelitian',
            'provider' => 'LPPM',
            'description' => 'Tanggal tidak valid saat ubah.',
            'open_date' => '2027-03-10',
            'close_date' => '2027-03-01',
        ])->assertSessionHasErrors('close_date');

        // document_url non-http/https ditolak
        $this->post(route('admin.grants.store'), [
            'title' => 'Hibah URL Tidak Aman',
            'category' => 'penelitian',
            'provider' => 'LPPM',
            'description' => 'Tes URL.',
            'open_date' => '2027-03-01',
            'close_date' => '2027-03-10',
            'document_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('document_url');
    }

    public function test_image_upload_validation_and_xss_escaping_work(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // File bukan gambar ditolak pada posts
        $this->post(route('admin.posts.store'), [
            'type' => 'berita',
            'title' => 'Berita File Salah',
            'content' => 'Konten',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        // File terlalu besar (> 2048 KB) ditolak pada facilities
        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas File Besar',
            'image' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ])->assertSessionHasErrors('image');

        // Upload valid berhasil disimpan & konten XSS ter-escape di halaman publik
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $xssPayload = '<script>alert("xss")</script> Aman';
        $this->post(route('admin.posts.store'), [
            'type' => 'berita',
            'title' => 'Berita Uji XSS',
            'content' => $xssPayload,
            'published_at' => Carbon::now(DummyPortalData::TIMEZONE)->subMinute()->format('Y-m-d\TH:i'),
            'image' => UploadedFile::fake()->createWithContent('sampul.png', $tinyPng),
        ])->assertRedirect(route('admin.posts.index', ['type' => 'berita']));

        $post = Post::query()->where('slug', 'berita-uji-xss')->firstOrFail();
        $this->assertNotNull($post->image);
        Storage::disk('public')->assertExists($post->image);

        $detail = $this->get(route('news.show', $post->slug));
        $detail->assertOk();
        $detail->assertDontSee('<script>alert("xss")</script>', false);
        $detail->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_admin_user_management_prevents_self_delete_and_self_downgrade(): void
    {
        $this->actingAs($this->admin);

        // Tidak boleh menghapus akun sendiri
        $this->delete(route('admin.users.destroy', $this->admin))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Tidak boleh menurunkan role akun sendiri
        $this->put(route('admin.users.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHasErrors('role');
        $this->assertSame(User::ROLE_ADMIN, $this->admin->fresh()->role);

        // Password opsional saat ubah user lain
        $oldHash = $this->editor->password;
        $this->put(route('admin.users.update', $this->editor), [
            'name' => 'Editor Diperbarui',
            'email' => $this->editor->email,
            'role' => User::ROLE_EDITOR,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));
        $this->editor->refresh();
        $this->assertSame('Editor Diperbarui', $this->editor->name);
        $this->assertSame($oldHash, $this->editor->password);
    }

    public function test_admin_settings_and_study_programs_update_public_homepage(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.settings.update'), [
            'sambutan' => 'Sambutan Terbaru Dari Database.',
            'visi' => 'Visi Baru 2035.',
            'misi' => "Misi Satu Baru\nMisi Dua Baru",
        ])->assertRedirect(route('admin.settings.edit'));

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Sains Data',
            'level' => 'Sarjana (S1)',
            'description' => 'Riset analitik data daerah.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->assertSame('Visi Baru 2035.', Setting::getValue('visi'));

        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('Sambutan Terbaru Dari Database.');
        $home->assertSee('Visi Baru 2035.');
        $home->assertSee('Misi Satu Baru');
        $home->assertSee('Sains Data');
    }
}
