<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\User;
use App\Support\MediaStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_uploads_use_configured_media_disk_for_supabase(): void
    {
        config()->set('filesystems.media_disk', 'supabase');
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'type' => 'berita',
                'title' => 'Uji Supabase Storage Post',
                'content' => 'Isi berita untuk uji disk supabase.',
                'image' => UploadedFile::fake()->createWithContent('supabase-post.png', $tinyPng),
            ])
            ->assertRedirect(route('admin.posts.index', ['type' => 'berita']));

        $post = Post::query()->where('slug', 'uji-supabase-storage-post')->firstOrFail();
        $this->assertNotNull($post->image);
        Storage::disk('supabase')->assertExists($post->image);
        $this->assertSame('supabase', MediaStorage::diskName());

        // Menghapus post juga menghapus file di disk yang dikonfigurasi
        $oldPostPath = $post->image;
        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index', ['type' => 'berita']));
        Storage::disk('supabase')->assertMissing($oldPostPath);

        // Fasilitas juga menggunakan disk supabase
        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Lab Uji Supabase',
                'description' => 'Fasilitas uji.',
                'image' => UploadedFile::fake()->createWithContent('supabase-lab.png', $tinyPng),
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Lab Uji Supabase')->firstOrFail();
        Storage::disk('supabase')->assertExists($facility->image);
    }
}
