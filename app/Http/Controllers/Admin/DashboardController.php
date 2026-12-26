<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grant;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalNews' => Post::query()->ofType(Post::TYPE_NEWS)->count(),
            'totalAnnouncements' => Post::query()->ofType(Post::TYPE_ANNOUNCEMENT)->count(),
            'totalGrants' => Grant::query()->count(),
        ]);
    }
}
