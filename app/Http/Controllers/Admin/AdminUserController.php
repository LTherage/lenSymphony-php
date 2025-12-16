<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'administrateur']);
    }

    // Liste des utilisateurs
    public function index()
    {
        $users = Utilisateur::orderBy('id', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    // Formulaire de création
    public function create()
    {
        return view('admin.users.create');
    }

    // Enregistrer un nouvel utilisateur
    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required','string','max:50'],
            'email' => ['required','email','max:255', Rule::unique('utilisateurs')],
            'password' => ['required','string','min:8','regex:/[A-Z]/','regex:/[a-z]/','regex:/[0-9]/','confirmed'],
            'role' => ['required', Rule::in(['utilisateur', 'arrangeur', 'administrateur'])],
        ]);

        $user = Utilisateur::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    // Formulaire d'édition
    public function edit(Utilisateur $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Mettre à jour l'utilisateur
    public function update(Request $request, Utilisateur $user)
    {
        $data = $request->validate([
            'username' => ['required','string','max:50'],
            'email' => ['required','email','max:255', Rule::unique('utilisateurs')->ignore($user->id)],
            'password' => ['nullable','string','min:8','regex:/[A-Z]/','regex:/[a-z]/','regex:/[0-9]/','confirmed'],
            'role' => ['required', Rule::in(['utilisateur', 'arrangeur', 'administrateur'])],
        ]);

        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    // Supprimer l'utilisateur
    public function destroy(Utilisateur $user)
    {
        // Empêcher la suppression du dernier administrateur
        if ($user->isAdmin() && Utilisateur::where('role', 'administrateur')->count() === 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }
}
