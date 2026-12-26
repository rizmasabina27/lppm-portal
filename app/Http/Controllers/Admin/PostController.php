<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\DummyPortalData;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $type = trim((string) $request->query('type', ''));
        if (! in_array($type, Post::TYPES, true)) {
            $type = '';
        }

        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->with('user:id,name')
            ->when($type !== '', fn ($query) => $query->ofType($type))
            ->when($search !== '', fn ($query) => $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($search).'%']))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'type' => $type,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $defaultType = (string) $request->query('type', Post::TYPE_NEWS);
        if (! in_array($defaultType, Post::TYPES, true)) {
            $defaultType = Post::TYPE_NEWS;
        }

        return view('admin.posts.form', [
            'post' => new Post(['type' => $defaultType]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['title'];

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = MediaStorage::store($request->file('image'), 'posts');
        }

        $publishedAt = ! empty($validated['published_at'])
            ? Carbon::parse($validated['published_at'], DummyPortalData::TIMEZONE)
            : null;

        Post::query()->create([
            'user_id' => $request->user()->id,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'slug' => SlugGenerator::unique(Post::class, $slugSource),
            'content' => $validated['content'],
            'image' => $imagePath,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.posts.index', ['type' => $validated['type']])
            ->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatePost($request);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['title'];

        $imagePath = $post->image;
        if ($request->boolean('remove_image') && $post->image !== null) {
            $post->deleteStoredImage();
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $post->deleteStoredImage();
            $imagePath = MediaStorage::store($request->file('image'), 'posts');
        }

        $publishedAt = ! empty($validated['published_at'])
            ? Carbon::parse($validated['published_at'], DummyPortalData::TIMEZONE)
            : null;

        $post->update([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'slug' => SlugGenerator::unique(Post::class, $slugSource, $post->id),
            'content' => $validated['content'],
            'image' => $imagePath,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.posts.index', ['type' => $validated['type']])
            ->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $type = $post->type;
        $post->deleteStoredImage();
        $post->delete();

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('success', 'Konten berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'string', Rule::in(Post::TYPES)],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'type.required' => 'Tipe konten wajib dipilih.',
            'type.in' => 'Tipe konten harus berita atau pengumuman.',
            'title.required' => 'Judul wajib diisi.',
            'content.required' => 'Isi konten wajib diisi.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
