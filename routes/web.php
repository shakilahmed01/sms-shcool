<?php

use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
 * Admin area — only super_admin and admin roles may enter.
 * Individual routes are further gated by granular permissions.
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/settings', [SchoolSettingController::class, 'edit'])
            ->middleware('permission:settings.view')
            ->name('settings.edit');
        Route::put('/settings', [SchoolSettingController::class, 'update'])
            ->middleware('permission:settings.update')
            ->name('settings.update');
    });

require __DIR__.'/auth.php';
