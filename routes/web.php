<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('dashboard/gallery', 'pages::gallery.my-gallery')->name('gallery.mine');
    Route::post('dashboard/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::patch('dashboard/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('dashboard/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
});

require __DIR__.'/settings.php';
