<?php

namespace App\Http\Controllers;

use App\Support\DummyPortalData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $settings = DummyPortalData::settings();
        $allGrants = DummyPortalData::grants();

        $featuredOpenGrants = $allGrants
            ->where('status', 'Dibuka')
            ->sortBy('close_date')
            ->take(2)
            ->values();

        // Tampilkan 3 hibah terbaru yang mewakili status Dibuka, Belum Dibuka, dan Ditutup
        $latestGrants = collect([
            $allGrants->firstWhere('status', 'Dibuka'),
            $allGrants->firstWhere('status', 'Belum Dibuka'),
            $allGrants->firstWhere('status', 'Ditutup'),
        ])->filter()->values();

        $posts = DummyPortalData::posts();
        $latestNews = $posts->where('type', 'berita')->take(3)->values();
        $latestAnnouncements = $posts->where('type', 'pengumuman')->take(4)->values();

        return view('public.home', [
            'settings' => $settings,
            'featuredOpenGrants' => $featuredOpenGrants,
            'latestGrants' => $latestGrants,
            'latestNews' => $latestNews,
            'latestAnnouncements' => $latestAnnouncements,
            'studyPrograms' => DummyPortalData::studyPrograms(),
            'facilities' => DummyPortalData::facilities(),
        ]);
    }

    public function grants(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $allowedCategories = ['penelitian', 'pengabdian'];
        if (! in_array($category, $allowedCategories, true)) {
            $category = '';
        }

        $allowedStatuses = ['Belum Dibuka', 'Dibuka', 'Ditutup'];
        if (! in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        $grants = DummyPortalData::grants()
            ->when($search !== '', function ($collection) use ($search) {
                $needle = mb_strtolower($search);

                return $collection->filter(fn (array $grant) => str_contains(mb_strtolower($grant['title']), $needle));
            })
            ->when($category !== '', fn ($collection) => $collection->where('category', $category))
            ->when($status !== '', fn ($collection) => $collection->where('status', $status))
            ->sortBy('close_date')
            ->values();

        $query = array_filter([
            'q' => $search !== '' ? $search : null,
            'category' => $category !== '' ? $category : null,
            'status' => $status !== '' ? $status : null,
        ], fn ($value) => $value !== null);

        $paginatedGrants = DummyPortalData::paginate(
            $grants,
            6,
            (int) $request->query('page', 1),
            route('grants.index'),
            $query
        );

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
        $grant = DummyPortalData::grants()->firstWhere('slug', $slug);

        abort_if($grant === null, 404);

        return view('public.grants.show', [
            'grant' => $grant,
        ]);
    }

    public function news(Request $request): View
    {
        $news = DummyPortalData::posts()
            ->where('type', 'berita')
            ->values();

        $paginatedNews = DummyPortalData::paginate(
            $news,
            6,
            (int) $request->query('page', 1),
            route('news.index')
        );

        return view('public.posts.news-index', [
            'posts' => $paginatedNews,
        ]);
    }

    public function announcements(Request $request): View
    {
        $announcements = DummyPortalData::posts()
            ->where('type', 'pengumuman')
            ->values();

        $paginatedAnnouncements = DummyPortalData::paginate(
            $announcements,
            5,
            (int) $request->query('page', 1),
            route('announcements.index')
        );

        return view('public.posts.announcements-index', [
            'posts' => $paginatedAnnouncements,
        ]);
    }

    public function newsDetail(string $slug): View
    {
        return $this->showPost($slug, 'berita');
    }

    public function announcementDetail(string $slug): View
    {
        return $this->showPost($slug, 'pengumuman');
    }

    private function showPost(string $slug, string $type): View
    {
        $post = DummyPortalData::posts()
            ->where('type', $type)
            ->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        return view('public.posts.show', [
            'post' => $post,
        ]);
    }
}
