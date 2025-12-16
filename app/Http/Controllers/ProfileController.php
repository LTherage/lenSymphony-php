<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Affiche le profil de l'utilisateur connecté
    public function show()
    {
        $user = auth()->user();

        // Partitions créées par l'utilisateur
        $partitions = $user->partitions()->latest()->get();

        // Arrangements créés par l'utilisateur
        $arrangements = $user->arrangements()->latest()->get();

        return view('profile.show', compact('user', 'partitions', 'arrangements'));
    }



    // Met à jour le profil de l'utilisateur
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:utilisateurs,email,' . $user->id,
            'avatar' => 'nullable|string|url|max:255',
            'password' => 'nullable|string|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/|confirmed',
        ]);

        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if ($request->filled('avatar')) {
            $user->avatar = $request->input('avatar');
        }

        // Gestion du mot de passe
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil mis à jour avec succès !');
    }

    public function comments()
    {
        $user = Auth::user();

        $comments = Commentaire::with(['arrangement'])
            ->withCount('likes')
            ->where('user_id', $user->id)
            ->orderByDesc('dateAjout')
            ->paginate(15);

        return view('profile.comments', compact('user', 'comments'));
    }
}
