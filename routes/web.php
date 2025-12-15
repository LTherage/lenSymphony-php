<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ArrangementController;
use Illuminate\Support\Facades\Route;

// ============================================================
// ROUTES PUBLIQUES (Visiteur + Authentifiés)
// ============================================================

Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

// ============================================================
// ROUTES D'AUTHENTIFICATION (Guest)
// ============================================================

Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('auth.login'); })->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', function () { return view('auth.register'); })->name('register');
    Route::post('/register', [\Laravel\Fortify\Http\Controllers\RegisteredUserController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// Déconnexion (auth)
Route::post('/logout', [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth');

// ============================================================
// ROUTES UTILISATEUR (auth) - index / show / destroy
// ============================================================

Route::middleware('auth')->group(function() {
    // Profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Partitions
    Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
    Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show')->whereNumber('partition');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy')->whereNumber('partition');

    // Arrangements
    Route::get('/arrangements', [ArrangementController::class, 'index'])->name('arrangements.index');
    Route::get('/arrangements/{arrangement}', [ArrangementController::class, 'show'])->name('arrangements.show')->whereNumber('arrangement');
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])->name('arrangements.destroy')->whereNumber('arrangement');
});

// ============================================================
// ROUTES CREATE / EDIT / STORE / UPDATE (auth + policies)
// ============================================================

Route::middleware('auth')->group(function() {
    // Partitions
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit')->whereNumber('partition');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update')->whereNumber('partition');

    // Arrangements
    Route::get('/arrangements/create', [ArrangementController::class, 'create'])->name('arrangements.create');
    Route::post('/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');
    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])->name('arrangements.edit')->whereNumber('arrangement');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])->name('arrangements.update')->whereNumber('arrangement');
});

// ============================================================
// ROUTES ADMINISTRATEUR (auth + administrateur)
// ============================================================

Route::middleware(['auth', 'administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->only(['index','create','store','edit','update','destroy']);
});
