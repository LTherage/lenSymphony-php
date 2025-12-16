<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PartitionController extends Controller
{
    public function index(Request $request)
    {
        $query = Partition::query();

        if ($request->filled('titre')) {
            $query->where('titre', 'like', '%' . $request->titre . '%');
        }
        if ($request->filled('compositeur')) {
            $query->where('compositeur', 'like', '%' . $request->compositeur . '%');
        }
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        $partitions = $query->with('utilisateur')->orderBy('dateAjout', 'desc')->paginate(12);
        return view('partitions.index', compact('partitions'));
    }


    public function show(Partition $partition)
    {
        $partition->load('utilisateur', 'arrangements');
        return view('partitions.show', compact('partition'));
    }

    public function create()
    {
        $this->authorize('create', Partition::class);
        return view('partitions.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Partition::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:50',
            'compositeur' => 'required|string|max:50',
            'genre' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
            'xml_file' => 'required|file|mimes:xml',
            'pdf_file' => 'nullable|file|mimes:pdf',
        ]);

        $xmlPath = $request->file('xml_file')->store('partitions', 'public');
        $pdfPath = $request->file('pdf_file') ? $request->file('pdf_file')->store('partitions', 'public') : null;

        $partition = Partition::create([
            'titre' => $validated['titre'],
            'compositeur' => $validated['compositeur'],
            'genre' => $validated['genre'],
            'description' => $validated['description'] ?? null,
            'xml_path' => $xmlPath,
            'pdf_path' => $pdfPath,
            'dateAjout' => now(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Partition créée avec succès !');
    }

    public function edit(Partition $partition)
    {
        $this->authorize('update', $partition);
        return view('partitions.edit', compact('partition'));
    }

    public function update(Request $request, Partition $partition)
    {
        $this->authorize('update', $partition);

        $validated = $request->validate([
            'titre' => 'required|string|max:50',
            'compositeur' => 'required|string|max:50',
            'genre' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
            'xml_file' => 'nullable|file|mimes:xml',
            'pdf_file' => 'nullable|file|mimes:pdf',
        ]);

        $partition->update([
            'titre' => $validated['titre'],
            'compositeur' => $validated['compositeur'],
            'genre' => $validated['genre'],
            'description' => $validated['description'] ?? null,
        ]);

        if ($request->hasFile('xml_file')) {
            if ($partition->xml_path) Storage::disk('public')->delete($partition->xml_path);
            $partition->xml_path = $request->file('xml_file')->store('partitions', 'public');
            $partition->save();
        }

        if ($request->hasFile('pdf_file')) {
            if ($partition->pdf_path) Storage::disk('public')->delete($partition->pdf_path);
            $partition->pdf_path = $request->file('pdf_file')->store('partitions', 'public');
            $partition->save();
        }

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Partition mise à jour avec succès !');
    }

    public function destroy(Partition $partition)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->id !== $partition->user_id || !in_array($user->role, ['arrangeur', 'administrateur'])) {
            abort(403);
        }

        if ($partition->arrangements()->count() > 0) {
            return redirect()->back()->withErrors(['delete' => 'Impossible de supprimer : cette partition possède des arrangements associés.']);
        }

        if (!empty($partition->xml_path)) {
            Storage::disk('public')->delete($partition->xml_path);
        }
        if (!empty($partition->pdf_path)) {
            Storage::disk('public')->delete($partition->pdf_path);
        }

        $partition->delete();

        return redirect()->route('partitions.index')->with('success', 'Partition supprimée avec succès.');
    }
}
