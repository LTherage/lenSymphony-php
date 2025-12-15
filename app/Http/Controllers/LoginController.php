<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Chercher l'utilisateur par email avec LOWER pour être insensible à la casse
        $user = Utilisateur::whereRaw('LOWER(email) = ?', [strtolower($credentials['email'])])->first();

        // Vérifier le mot de passe
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
            ])->onlyInput('email');
        }

        // Connecter l'utilisateur
        Auth::login($user, $request->boolean('remember'));

        return redirect()->intended('/');
    }
}
