<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Grant;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DummyPortalData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => env('LPPM_ADMIN_EMAIL', 'admin@lppm.ac.id')],
            [
                'name' => 'Dr. Ratna Sari, M.Si.',
                'password' => Hash::make(env('LPPM_ADMIN_PASSWORD', 'password')),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => Carbon::now(DummyPortalData::TIMEZONE),
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => env('LPPM_EDITOR_EMAIL', 'editor@lppm.ac.id')],
            [
                'name' => 'Budi Santoso, S.Kom.',
                'password' => Hash::make(env('LPPM_EDITOR_PASSWORD', 'password')),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => Carbon::now(DummyPortalData::TIMEZONE),
            ]
        );

        // Pengaturan Profil LPPM (sambutan, visi, misi)
        $defaultSettings = DummyPortalData::settings();
        Setting::setValue('sambutan', $defaultSettings['sambutan']);
        Setting::setValue('visi', $defaultSettings['visi']);
        Setting::setValue('misi', implode("\n", $defaultSettings['misi']));

        // Program Hibah
        foreach (DummyPortalData::grants() as $index => $item) {
            Grant::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $index % 3 === 0 ? $editor->id : $admin->id,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'provider' => $item['provider'],
                    'description' => $item['description'],
                    'requirements' => $item['requirements'],
                    'max_funding' => $item['max_funding'],
                    'open_date' => $item['open_date'],
                    'close_date' => $item['close_date'],
                    'document_url' => $item['document_url'],
                ]
            );
        }

        // Berita & Pengumuman yang sudah terbit
        foreach (DummyPortalData::posts() as $index => $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $index % 2 === 0 ? $admin->id : $editor->id,
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'content' => $item['content'],
                    'image' => $item['image'] ?? null,
                    'published_at' => Carbon::parse($item['published_at'], DummyPortalData::TIMEZONE),
                ]
            );
        }

        // 1 contoh draf berita (tidak tampil di halaman publik)
        Post::query()->updateOrCreate(
            ['slug' => 'draf-rilis-laporan-tahunan-lppm'],
            [
                'user_id' => $admin->id,
                'type' => Post::TYPE_NEWS,
                'title' => 'Draf Rilis Laporan Tahunan LPPM (Tidak Tampil Publik)',
                'content' => 'Konten ini masih berstatus draf dan tidak ditampilkan kepada pengunjung publik.',
                'image' => null,
                'published_at' => null,
            ]
        );

        // Program Studi (hanya tampil di beranda)
        foreach (DummyPortalData::studyPrograms() as $prodi) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $prodi['slug']],
                [
                    'name' => $prodi['name'],
                    'level' => $prodi['level'],
                    'description' => $prodi['description'],
                ]
            );
        }

        // Fasilitas (hanya tampil di beranda)
        foreach (DummyPortalData::facilities() as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                [
                    'description' => $facility['description'],
                    'image' => $facility['image'] ?? null,
                ]
            );
        }
    }
}
