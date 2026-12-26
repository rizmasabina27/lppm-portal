<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GrantController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/info-hibah', [PublicController::class, 'grants'])->name('grants.index');
Route::get('/hibah/{slug}', [PublicController::class, 'grantDetail'])->name('grants.show');

Route::get('/berita', [PublicController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('news.show');

Route::get('/pengumuman', [PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementDetail'])->name('announcements.show');

// Autentikasi Admin/Editor (tanpa pendaftaran publik)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (Admin & Editor)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Berita & Pengumuman (Admin & Editor)
        Route::resource('berita-pengumuman', PostController::class)
            ->except(['show'])
            ->parameters(['berita-pengumuman' => 'post'])
            ->names('posts');

        // Info Hibah (Admin & Editor)
        Route::resource('hibah', GrantController::class)
            ->except(['show'])
            ->parameters(['hibah' => 'grant'])
            ->names('grants');

        // Modul Khusus Admin
        Route::middleware('role:admin')->group(function () {
            Route::resource('program-studi', StudyProgramController::class)
                ->except(['show'])
                ->parameters(['program-studi' => 'studyProgram'])
                ->names('study-programs');

            Route::resource('fasilitas', FacilityController::class)
                ->except(['show'])
                ->parameters(['fasilitas' => 'facility'])
                ->names('facilities');

            Route::get('pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('pengaturan', [SettingController::class, 'update'])->name('settings.update');

            Route::resource('pengguna', UserController::class)
                ->except(['show'])
                ->parameters(['pengguna' => 'user'])
                ->names('users');
        });
    });
