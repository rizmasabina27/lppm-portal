<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/info-hibah', [PublicController::class, 'grants'])->name('grants.index');
Route::get('/hibah/{slug}', [PublicController::class, 'grantDetail'])->name('grants.show');

Route::get('/berita', [PublicController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('news.show');

Route::get('/pengumuman', [PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementDetail'])->name('announcements.show');
