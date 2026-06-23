<?php

use App\Http\Controllers\CollectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'home/index', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('collections', CollectionController::class);
    Route::resource('collections.links', LinkController::class)
        ->scoped()
        ->only(['create', 'edit', 'store', 'update', 'destroy']);

    Route::post('links/preview', [LinkController::class, 'preview'])->name('links.preview');
});

require __DIR__.'/settings.php';
