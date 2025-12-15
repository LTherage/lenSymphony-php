<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use Illuminate\Http\Request;

class ArrangementController extends Controller
{
    public function index()
    {
        $arrangements = Arrangement::latest()->paginate(20);
        return view('arrangements.index', compact('arrangements'));
    }

    public function create()
    {
        return view('arrangements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            // ajouter les règles nécessaires
        ]);

        Arrangement::create($data);

        return redirect()->route('arrangements.index')->with('success', 'Arrangement créé.');
    }

    public function show(Arrangement $arrangement)
    {
        return view('arrangements.show', compact('arrangement'));
    }

    public function edit(Arrangement $arrangement)
    {
        return view('arrangements.edit', compact('arrangement'));
    }

    public function update(Request $request, Arrangement $arrangement)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            // ajouter les règles nécessaires
        ]);

        $arrangement->update($data);

        return redirect()->route('arrangements.show', $arrangement)->with('success', 'Arrangement mis à jour.');
    }

    public function destroy(Arrangement $arrangement)
    {
        $arrangement->delete();

        return redirect()->route('arrangements.index')->with('success', 'Arrangement supprimé.');
    }
}
