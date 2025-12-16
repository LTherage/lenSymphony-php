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

// Permettre l'affichage public des pages "show"
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])
    ->name('partitions.show')
    ->whereNumber('partition');

Route::get('/arrangements/{arrangement}', [ArrangementController::class, 'show'])
    ->name('arrangements.show')
    ->whereNumber('arrangement');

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
// ROUTES UTILISATEUR (auth) - index / destroy / profil
// ============================================================
Route::middleware('auth')->group(function() {
    // Profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Liste des commentaires d'un utilisateur (depuis le profil)
    Route::get('/profile/comments', [ProfileController::class, 'comments'])->name('profile.comments');

    // Partitions (index / destroy / create/edit/store/update sont plus bas)
    Route::get('/partitions', [\App\Http\Controllers\PartitionController::class, 'index'])->name('partitions.index');
    Route::delete('/partitions/{partition}', [\App\Http\Controllers\PartitionController::class, 'destroy'])
        ->name('partitions.destroy')->middleware('auth')-> whereNumber('partition');

    // Arrangements (index / destroy)
    Route::get('/arrangements', [\App\Http\Controllers\ArrangementController::class, 'index'])->name('arrangements.index');
    Route::delete('/arrangements/{arrangement}', [\App\Http\Controllers\ArrangementController::class, 'destroy'])
        ->name('arrangements.destroy')->whereNumber('arrangement');

    // Routes pour la gestion des commentaires et likes (nécessite auth)
    // Commentaires : store / update / destroy
    Route::post('/arrangements/{arrangement}/comments', [\App\Http\Controllers\CommentaireController::class, 'store'])
        ->name('arrangements.comments.store')->whereNumber('arrangement');

    Route::put('/arrangements/{arrangement}/comments/{comment}', [\App\Http\Controllers\CommentaireController::class, 'update'])
        ->name('arrangements.comments.update')->whereNumber('arrangement')->whereNumber('comment');

    Route::delete('/arrangements/{arrangement}/comments/{comment}', [\App\Http\Controllers\CommentaireController::class, 'destroy'])
        ->name('arrangements.comments.destroy')->whereNumber('arrangement')->whereNumber('comment');

    // Likes / dislikes toggle
    Route::post('/arrangements/{arrangement}/comments/{comment}/toggle-like', [\App\Http\Controllers\CommentaireController::class, 'toggle'])
        ->name('arrangements.comments.toggle')
        ->whereNumber('arrangement')
        ->whereNumber('comment');

    Route::post('/arrangements/{arrangement}/likes/toggle', [ArrangementController::class, 'toggleLike'])
        ->name('arrangements.likes.toggle')
        ->whereNumber('arrangement')
        ->middleware('auth');
});

// ============================================================
// ROUTES CREATE / EDIT / STORE / UPDATE (auth + policies)
// ============================================================
Route::middleware('auth')->group(function() {
    // Partitions
    Route::get('/partitions/create', [\App\Http\Controllers\PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [\App\Http\Controllers\PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}/edit', [\App\Http\Controllers\PartitionController::class, 'edit'])
        ->name('partitions.edit')->whereNumber('partition');
    Route::put('/partitions/{partition}', [\App\Http\Controllers\PartitionController::class, 'update'])
        ->name('partitions.update')->whereNumber('partition');

    // Arrangements
    Route::get('/arrangements/create', [\App\Http\Controllers\ArrangementController::class, 'create'])->name('arrangements.create');
    Route::post('/arrangements', [\App\Http\Controllers\ArrangementController::class, 'store'])->name('arrangements.store');
    Route::get('/arrangements/{arrangement}/edit', [\App\Http\Controllers\ArrangementController::class, 'edit'])
        ->name('arrangements.edit')->whereNumber('arrangement');
    Route::put('/arrangements/{arrangement}', [\App\Http\Controllers\ArrangementController::class, 'update'])
        ->name('arrangements.update')->whereNumber('arrangement');
});

// ============================================================
// ROUTES ADMINISTRATEUR (auth + administrateur)
// ============================================================
Route::middleware(['auth', 'administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->only(['index','create','store','edit','update','destroy']);
});


Route::post(
    '/arrangements/{arrangement}/generate-wav',
    [\App\Http\Controllers\ArrangementController::class, 'generateWav']
)->name('arrangements.generate.wav')->middleware('auth');

Route::post('/arrangements/{arrangement}/play', [ArrangementController::class, 'play'])
    ->name('arrangements.play');
