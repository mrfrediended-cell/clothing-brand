<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/users', function () {
        return view('admin.users');
    })->name('users');
    Route::get('/users/{user}/edit', [\App\Http\Controllers\AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [\App\Http\Controllers\AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-ban', [\App\Http\Controllers\AdminUserController::class, 'toggleBan'])->name('users.toggle-ban');
    
    Route::resource('/products', \App\Http\Controllers\AdminProductController::class);
    
    Route::get('/frontend', [\App\Http\Controllers\AdminFrontendController::class, 'index'])->name('frontend');
    Route::post('/frontend', [\App\Http\Controllers\AdminFrontendController::class, 'update'])->name('frontend.update');
});

require __DIR__.'/auth.php';
