<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Affiche la liste de tous les utilisateurs (admin seulement)
     */
    public function index() {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }


    /**
     * Supprimer un utilisateur (admin seulement)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'Utilisateur supprimé avec succès');
    }

    public function edit($id) {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email', 'role']));
        return redirect()->route('admin.user.index')->with('success', 'Utilisateur mis à jour.');
    }

    public function create() {
        return view('admin.user.create');
    }

    public function store(Request $request) {
        $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'avatar' => 'nullable|url',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.user.index')->with('success', 'Utilisateur créé avec succès.');
    }
}
