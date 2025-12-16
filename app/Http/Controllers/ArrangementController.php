<?php

namespace App\Http\Controllers;

use App\Helpers\LenSymphonyHelper;
use App\Models\Arrangement;
use App\Models\Instrument;
use App\Models\Partition;
use Illuminate\Http\Request;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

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
        $partition = Partition::findOrFail($partitionId);

        // À terme : parser le XML pour extraire les pistes
        $tracks = ['P1.1', 'P1.2']; // temporaire ou issu du XML

        $instruments = Instrument::all();

        return view('arrangements.create', compact(
            'partition',
            'tracks',
            'instruments'
        ));
    }

    public function play(Arrangement $arrangement)
    {
        $partition = $arrangement->partition;

        // Chemin absolu vers le MusicXML
        $musicXmlPath = storage_path(
            'app/public/partitions/' . $partition->xml_path // adapte au nom exact de ta colonne
        );

        // Chemin du JAR (par exemple dans storage/app/java/LenSymphony.jar)
        $jarPath = base_path('java/LenSymphony.jar');


        if (! file_exists($jarPath)) {
            return back()->with('error', 'LenSymphony JAR introuvable.');
        }

        if (! file_exists($musicXmlPath)) {
            return back()->with('error', 'Fichier MusicXML introuvable.');
        }

        // Instruments ordonnés → "PIANO,VIOLIN,PIANO"
        $instrumentNames = $arrangement->instruments
            ->sortBy('pivot.track_index')
            ->pluck('name')
            ->implode(',');

        $process = new Process([
            'java',
            '-jar',
            $jarPath,
            $musicXmlPath,
            $instrumentNames,
        ]);

        $process->setTimeout(60);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return back()->with('status', 'Lecture / synthèse effectuée');
    }

    public function show(Arrangement $arrangement)
    {
        return view('arrangements.show', compact('arrangement'));
    }

    public function edit(Arrangement $arrangement)
    {
        $this->authorize('update', $arrangement);

        $instruments = Instrument::all();
        $tracks = $arrangement->pistes ?? [];

        $currentInstruments = $arrangement->instruments
            ->sortBy('pivot.track_index')
            ->values();

        return view('arrangements.edit', compact('arrangement', 'tracks', 'instruments', 'currentInstruments'));
    }


    public function update(Request $request, Arrangement $arrangement)
    {
        $this->authorize('update', $arrangement);

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'date' => 'nullable|date',
            'pistes' => 'required|array',
            'pistes.*.instrument' => 'required|string|max:100',
            'pistes.*.nom' => 'required|string|max:100',
        ]);

        $arrangement->update([
            'titre' => $data['titre'],
            'dateAjout' => $data['date'] ?? $arrangement->dateAjout,
            'pistes' => $data['pistes'],
        ]);

        \App\Jobs\GenerateWavJob::dispatch($arrangement);

        return redirect()->route('arrangements.show', $arrangement)->with('success', 'Arrangement mis à jour.');
    }

    public function destroy(Arrangement $arrangement)
    {
        $this->authorize('delete', $arrangement);

        $arrangement->delete();

        return redirect()->back()->with('success', 'Arrangement supprimé.');
    }

    public function toggleLike(Request $request, Arrangement $arrangement)
    {
        $data = $request->validate([
            'type' => 'required|in:like,dislike',
        ]);

        $user = auth()->user();
        if (!$user) return redirect()->route('login');

        $existing = $arrangement->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            if ($existing->type === $data['type']) {
                $existing->delete();
            } else {
                $existing->update(['type' => $data['type']]);
            }
        } else {
            $arrangement->likes()->create([
                'user_id' => $user->id,
                'type' => $data['type'],
            ]);
        }

        return back();
    }
    public function generateWav(Arrangement $arrangement)
    {
        $this->authorize('update', $arrangement);

        $xmlFile = $arrangement->partition->xml_path;
        if (empty($xmlFile)) {
            return back()->with('error', 'Aucun fichier MusicXML associé à cette partition.');
        }

        $xmlPath = storage_path('app/public/' . $xmlFile);

        $instrumentNames = $arrangement->instruments
            ->sortBy('pivot.track_index')
            ->pluck('name')
            ->implode(',');

        $ok = LenSymphonyHelper::generateWav($xmlPath, $instrumentNames);

        if (! $ok) {
            return back()->with('error', 'Erreur lors de la génération audio.');
        }

        return back()->with('success', 'Génération audio terminée.');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'partition_id'   => ['required', 'exists:partitions,id'],
            'titre'          => ['required', 'string', 'max:50'],
            'description'    => ['nullable', 'string', 'max:500'],
            'instruments.0'  => ['required', 'exists:instruments,id'],
            'instruments.*'  => ['nullable', 'exists:instruments,id'],
        ]);

        $partition = Partition::findOrFail($data['partition_id']);

        $instrumentIds = collect($data['instruments'])
            ->filter(fn ($id) => !empty($id))
            ->values()
            ->all();

        $arrangement = Arrangement::create([
            'partition_id' => $partition->id,
            'user_id'      => auth()->id(),
            'titre'        => $data['titre'],
            'description'  => $data['description'] ?? null,
        ]);

        $pivotData = [];
        foreach ($instrumentIds as $index => $instrumentId) {
            $pivotData[$instrumentId] = [
                'track_index' => $index,
                'track'       => 'P1.' . ($index + 1),
            ];
        }

        $arrangement->instruments()->sync($pivotData);

        return redirect()
            ->route('arrangements.show', $arrangement)
            ->with('success', 'Arrangement créé avec succès.');
    }




}
