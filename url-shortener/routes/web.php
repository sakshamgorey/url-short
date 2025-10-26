<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UrlController as AdminUrlController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [UrlController::class, 'index'])->name('home');
Route::post('/shorten', [UrlController::class, 'store'])->name('url.shorten');

// Dashboard route (for Breeze compatibility)
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/urls', [AdminUrlController::class, 'index'])->name('urls.index');
    Route::delete('/urls/{url}', [AdminUrlController::class, 'destroy'])->name('urls.destroy');
});

// Profile routes (from Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (must be before catch-all route)
require __DIR__.'/auth.php';

// Redirection route (must be last)
Route::get('/{shortCode}', [RedirectController::class, 'redirect'])->name('redirect');
