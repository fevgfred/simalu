<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\UMKMController;

// Home Page
Route::get('/', [PageController::class, 'home'])->name('home');

// Pages Routes
Route::get('/sejarah', [PageController::class, 'history'])->name('history');
Route::get('/wilayah', [PageController::class, 'regions'])->name('regions');
Route::get('/umkm', [PageController::class, 'umkm'])->name('umkm');
Route::get('/wisata', [PageController::class, 'tourism'])->name('tourism');
Route::get('/statistik', [PageController::class, 'statistics'])->name('statistics');
Route::get('/pemerintahan', [PageController::class, 'government'])->name('government');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');

// Resource Routes
Route::resource('news', NewsController::class);
Route::resource('agenda', AgendaController::class);
Route::resource('gallery-resource', GalleryController::class);

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('news', AdminNewsController::class, ['as' => 'admin']);
    Route::resource('agenda', AdminAgendaController::class, ['as' => 'admin']);
    Route::resource('gallery', AdminGalleryController::class, ['as' => 'admin']);
    Route::resource('umkm', UMKMController::class, ['as' => 'admin']);
});

require __DIR__.'/auth.php';
