<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use App\Models\Like;
use Illuminate\Http\Request;

class ArrangementController extends Controller
{
    public function index()
    {
        $arrangements = Arrangement::latest()->paginate(20);
        return view('arrangements.index', compact('arrangements'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Arrangement::class);

        $partitionId = $request->get('partition');
        $partition = \App\Models\Partition::findOrFail($partitionId);

        return view('arrangements.create', compact('partition'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'date' => 'nullable|date',
            'partition_id' => 'required|exists:partitions,id',
        ]);

        $data['user_id'] = auth()->id();
        $data['dateAjout'] = $data['date'] ?? now();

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
            'titre' => 'required|string|max:255',
            'date' => 'nullable|date',
        ]);

        if (isset($data['date'])) {
            $arrangement->dateAjout = $data['date'];
        }
        $arrangement->titre = $data['titre'];
        $arrangement->save();

        return redirect()->route('arrangements.show', $arrangement)->with('success', 'Arrangement mis à jour.');
    }

    public function destroy(Arrangement $arrangement)
    {
        $arrangement->delete();

        return redirect()
            ->back()
            ->with('success', 'Arrangement supprimé.');
    }

    public function toggleLike(Request $request, Arrangement $arrangement)
    {
        $data = $request->validate([
            'type' => 'required|in:like,dislike',
        ]);

        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $existing = Like::where('user_id', $user->id)
            ->where('arrangement_id', $arrangement->id)
            ->first();

        if ($existing) {
            if ($existing->type === $data['type']) {
                $existing->delete();
            } else {
                $existing->type = $data['type'];
                $existing->save();
            }
        } else {
            Like::create([
                'user_id' => $user->id,
                'arrangement_id' => $arrangement->id,
                'type' => $data['type'],
            ]);
        }

        return back();
    }
}
