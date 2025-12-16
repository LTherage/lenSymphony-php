<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use App\Actions\Fortify\CreateNewUser;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Lie le contrat à l'implémentation
        $this->app->singleton(CreatesNewUsers::class, CreateNewUser::class);
    }

    public function boot(): void
    {
        // Authentification personnalisée avec email insensible à la casse
        Fortify::authenticateUsing(function ($request) {
            // Utiliser une comparaison insensible à la casse pour l'email
            $user = Utilisateur::whereRaw('LOWER(email) = ?', [strtolower($request->email)])->first();

            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }

            return null;
        });

        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgotPassword'));
        Fortify::resetPasswordView(fn ($request) => view('auth.resetPassword', ['request' => $request]));
        Fortify::verifyEmailView(fn () => view('auth.verify-email'));
    }
}
