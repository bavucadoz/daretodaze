<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Rute publik: bahasa antarmuka mengikuti pilihan pengunjung (disimpan di session).
Route::middleware(SetLocale::class)->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/stories', [ArticleController::class, 'index'])->name('stories.index');

    // Styleguide komponen, hanya tersedia di lingkungan lokal.
    if (app()->environment('local')) {
        Route::view('/styleguide', 'styleguide')->name('styleguide');
    }
});

// Mengganti bahasa.
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');