<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Public\ArchiveController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\IssueController;
use App\Http\Controllers\Public\PageController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Rute publik: bahasa antarmuka mengikuti pilihan pengunjung (disimpan di session).
Route::middleware(SetLocale::class)->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/stories', [ArticleController::class, 'index'])->name('stories.index');
    Route::get('/stories/{slug}', [ArticleController::class, 'show'])
        ->where('slug', '[a-z0-9\-]+')
        ->name('stories.show');

    Route::get('/issues', [IssueController::class, 'index'])->name('issues.index');
    Route::get('/issues/{slug}', [IssueController::class, 'show'])
        ->where('slug', '[a-z0-9\-]+')
        ->name('issues.show');

    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
    Route::get('/about', [PageController::class, 'about'])->name('about');

    // Styleguide komponen, hanya tersedia di lingkungan lokal.
    if (app()->environment('local')) {
        Route::view('/styleguide', 'styleguide')->name('styleguide');
    }

    // Alamat apa pun yang tidak dikenal tetap melewati middleware ini,
    // sehingga halaman 404 punya session dan bahasa yang benar.
    Route::fallback(fn () => abort(404));
});

// Mengganti bahasa.
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');