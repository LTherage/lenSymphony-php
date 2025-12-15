<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('home');})->name('home');

Route::get('/about', function () { return view('about');})->name('about');

Route::get('/contact', function () { return view('contact');})->name('contact');

// Routes profil (auth required)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Routes admin utilisateurs (exemple : seulement accessibles par administrateur)
Route::middleware(['auth','role:administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->only(['index','edit','update','destroy']);
});
