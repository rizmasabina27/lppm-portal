<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Grant;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Support\DummyPortalData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $settings = Setting::portalSettings();

        $allGrants = Grant::query()
            ->orderBy('close_date')
            ->get();

        $featuredOpenGrants = $allGrants
            ->filter(fn (Grant $grant) => $grant->status() === Grant::STATUS_OPEN)
            ->take(2)
            ->map(fn (Grant $grant) => $grant->toCardArray())
            ->values();

        // Tampilkan 3 hibah terbaru (prioritaskan perwakilan Dibuka, Belum Dibuka, Ditutup)
        $representativeGrants = collect([
            $allGrants->first(fn (Grant $grant) => $grant->status() === Grant::STATUS_OPEN),
            $allGrants->first(fn (Grant $grant) => $grant->status() === Grant::STATUS_UPCOMING),
            $allGrants->first(fn (Grant $grant) => $grant->status() === Grant::STATUS_CLOSED),
        ])->filter();

        $latestGrants = $representativeGrants
            ->concat($allGrants->reject(fn (Grant $grant) => $representativeGrants->contains('id', $grant->id)))
            ->take(3)
            ->map(fn (Grant $grant) => $grant->toCardArray())
            ->values();

        $latestNews = Post::query()
            ->with('user:id,name')
            ->published()
            ->ofType(Post::TYPE_NEWS)
            ->orderByDesc('published_at')
            ->take(3)
            ->get()
            ->map(fn (Post $post) => $this->formatPost($post))
            ->values();

        $latestAnnouncements = Post::query()
            ->with('user:id,name')
            ->published()
            ->ofType(Post::TYPE_ANNOUNCEMENT)
            ->orderByDesc('published_at')
            ->take(4)
            ->get()
            ->map(fn (Post $post) => $this->formatPost($post))
            ->values();

        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->get()
            ->map(fn (StudyProgram $prodi) => [
                'name' => $prodi->name,
                'slug' => $prodi->slug,
                'level' => $prodi->level,
                'description' => $prodi->description,
            ]);

        $facilities = Facility::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Facility $facility) => [
                'name' => $facility->name,
                'description' => $facility->description,
                'image' => $facility->image,
                'image_url' => $facility->imageUrl(),
                'icon' => 'flask-conical',
            ]);

        return view('public.home', [
            'settings' => $settings,
            'featuredOpenGrants' => $featuredOpenGrants,
            'latestGrants' => $latestGrants,
            'latestNews' => $latestNews,
            'latestAnnouncements' => $latestAnnouncements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
        ]);
    }

    public function grants(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        if (! in_array($category, Grant::CATEGORIES, true)) {
            $category = '';
        }

        if (! in_array($status, Grant::STATUSES, true)) {
            $status = '';
        }

        $paginatedGrants = Grant::query()
            ->when($search !== '', fn ($query) => $query->searchTitle($search))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->filterStatus($status))
            ->orderBy('close_date')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Grant $grant) => $grant->toCardArray());

        return view('public.grants.index', [
            'grants' => $paginatedGrants,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'todayFormatted' => DummyPortalData::formatDate(DummyPortalData::today()->toDateString(), true),
        ]);
    }

    public function grantDetail(string $slug): View
    {
        $grant = Grant::query()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.grants.show', [
            'grant' => $grant->toCardArray(),
        ]);
    }

    public function news(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $paginatedNews = Post::query()
            ->with('user:id,name')
            ->published()
            ->ofType(Post::TYPE_NEWS)
            ->when($search !== '', fn ($query) => $query->search($search))
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Post $post) => $this->formatPost($post));

        return view('public.posts.news-index', [
            'posts' => $paginatedNews,
            'search' => $search,
        ]);
    }

    public function announcements(): View
    {
        $paginatedAnnouncements = Post::query()
            ->with('user:id,name')
            ->published()
            ->ofType(Post::TYPE_ANNOUNCEMENT)
            ->orderByDesc('published_at')
            ->paginate(5)
            ->withQueryString()
            ->through(fn (Post $post) => $this->formatPost($post));

        return view('public.posts.announcements-index', [
            'posts' => $paginatedAnnouncements,
        ]);
    }

    public function newsDetail(string $slug): View
    {
        return $this->showPost($slug, Post::TYPE_NEWS);
    }

    public function announcementDetail(string $slug): View
    {
        return $this->showPost($slug, Post::TYPE_ANNOUNCEMENT);
    }

    private function showPost(string $slug, string $type): View
    {
        $post = Post::query()
            ->with('user:id,name')
            ->published()
            ->ofType($type)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.posts.show', [
            'post' => $this->formatPost($post),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPost(Post $post): array
    {
        return [
            'id' => $post->id,
            'type' => $post->type,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt(),
            'content' => $post->content,
            'image' => $post->image,
            'image_url' => $post->imageUrl(),
            'author' => $post->authorName(),
            'published_date_formatted' => $post->publishedDateFormatted(),
            'published_datetime_formatted' => $post->publishedDateTimeFormatted(),
        ];
    }
}
