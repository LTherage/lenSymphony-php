<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartitionController extends Controller
{
    /**
     * Afficher la liste des partitions (utilisateurs authentifiés)
     */
    public function index()
    {
        $partitions = Partition::with('utilisateur')
            ->orderBy('dateAjout', 'desc')
            ->paginate(12);

        return view('partitions.index', compact('partitions'));
    }

    /**
     * Afficher les détails d'une partition (utilisateurs authentifiés)
     */
    public function show(Partition $partition)
    {
        $partition->load('utilisateur', 'arrangements');
        return view('partitions.show', compact('partition'));
    }

    /**
     * Afficher le formulaire de création (arrangeur/admin)
     */
    public function create()
    {
        $this->authorize('create', Partition::class);
        return view('partitions.create');
    }

    /**
     * Enregistrer une nouvelle partition (arrangeur/admin)
     */
    public function store(Request $request)
    {
        $this->authorize('create', Partition::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:50',
            'compositeur' => 'required|string|max:50',
            'genre' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        $partition = Partition::create([
            'titre' => $validated['titre'],
            'compositeur' => $validated['compositeur'],
            'genre' => $validated['genre'],
            'description' => $validated['description'] ?? null,
            'dateAjout' => now(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Partition créée avec succès !');
    }

    /**
     * Afficher le formulaire de modification (créateur/admin)
     */
    public function edit(Partition $partition)
    {
        $this->authorize('update', $partition);
        return view('partitions.edit', compact('partition'));
    }

    /**
     * Mettre à jour une partition (créateur/admin)
     */
    public function update(Request $request, Partition $partition)
    {
        $this->authorize('update', $partition);

        $validated = $request->validate([
            'titre' => 'required|string|max:50',
            'compositeur' => 'required|string|max:50',
            'genre' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        $partition->update($validated);

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Partition mise à jour avec succès !');
    }

    /**
     * Supprimer une partition (créateur/admin, sans arrangements)
     */
    public function destroy(Partition $partition)
    {
        $this->authorize('delete', $partition);

        $partition->delete();

        // Redirect to home after deletion (user requested this behavior)
        return redirect()->route('home')
            ->with('success', 'Partition supprimée avec succès !');
    }
}
