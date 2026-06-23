<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::resource('campaigns', CampaignController::class)
        ->only(['index', 'store', 'show', 'destroy']);

    Route::resource('statuses', StatusController::class)
        ->only(['index', 'store']);
});

require __DIR__.'/settings.php';
