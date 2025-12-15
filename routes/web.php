<?php
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PartitionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArrangementController;

// ============================================================
// ROUTES PUBLIQUES (Visiteur + Authentifiés)
// ============================================================

Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

// ============================================================
// ROUTES D'AUTHENTIFICATION (Visiteur seulement - guest)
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

// Route de déconnexion (Authentifiés seulement)
Route::post('/logout', [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

// ============================================================
// ROUTES UTILISATEUR (Authentifiés seulement)
// ============================================================

Route::middleware('utilisateur')->group(function() {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Liste complète des partitions (utilisateurs connectés)
    Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
    // Contrainte numérique pour éviter que 'create' ou d'autres littéraux soient capturés
    Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show')->whereNumber('partition');
    // Allow authenticated users to request delete; actual permission checked in policy
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy')->whereNumber('partition');

    Route::get('/arrangements', [ArrangementController::class, 'index'])->name('arrangements.index');
    // Même contrainte pour les arrangements
    Route::get('/arrangements/{arrangement}', [ArrangementController::class, 'show'])->name('arrangements.show')->whereNumber('arrangement');
});

// ============================================================
// ROUTES ARRANGEUR (Arrangeur et Administrateur)
// ============================================================

Route::middleware(['arrangeur', 'administrateur'])->group(function() {
    // Création de partitions
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');

    // Modification de partitions (vérifiée dans la policy)
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');

    // Suppression de partitions (vérifiée dans la policy)
    // Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');
    // delete route moved to 'utilisateur' group so policy handles authorization

    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])->name('arrangements.edit');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])->name('arrangements.update');
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])->name('arrangements.destroy');
    Route::get('/arrangements/create', [ArrangementController::class, 'create'])->name('arrangements.create');
    Route::post('/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');

});

// ============================================================
// ROUTES ADMINISTRATEUR (Admin seulement)
// ============================================================

Route::middleware(['auth', 'administrateur'])->prefix('admin')->name('admin.')->group(function () {
    // Gestion des utilisateurs
    Route::resource('users', AdminUserController::class)->only(['index','create','store','edit','update','destroy']);
});

// Route de débogage temporaire pour inspecter l'utilisateur authentifié
Route::get('/_debug-auth', function () {
    $user = auth()->user();
    if (!$user) {
        return response()->json(['user' => null]);
    }
    return response()->json([
        'user' => [
            'id' => $user->id,
            'email' => $user->email,
            'username' => $user->username ?? null,
            'role' => $user->role ?? null,
        ],
    ]);
});
