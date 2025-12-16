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
        $jarPath = storage_path('app/java/LenSymphony.jar');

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
            $instrumentNames,   // 2ᵉ argument = string "INSTR1,INSTR2,..."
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
        $tracks = $arrangement->pistes ?? []; // ou re-parsing XML

        // On veut avoir pour chaque piste l'instrument actuel (via pivot)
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

        $xmlFile = $arrangement->partition->xml_path; // "partitions/xxx.xml"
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
        // Validation de la requête
        $data = $request->validate([
            'partition_id'                 => ['required', 'exists:partitions,id'],
            'titre'                        => ['required', 'string', 'min:5', 'max:50'],
            'description'                  => ['nullable', 'string', 'max:500'],
            'tracks'                       => ['required', 'array', 'min:1'],
            'tracks.*.name'               => ['required', 'string', 'max:100'],
            'tracks.*.instrument_id'      => ['required', 'exists:instruments,id'],
        ]);

        $partition = Partition::findOrFail($data['partition_id']);

        // Créer l'arrangement
        $arrangement = Arrangement::create([
            'partition_id' => $partition->id,
            'user_id'      => auth()->id(),
            'titre'        => $data['titre'],
            'description'  => $data['description'] ?? null,
            // On stocke les noms de pistes dans le JSON "pistes" pour info
            'pistes'       => collect($data['tracks'])->map(fn($t) => [
                'name' => $t['name'],
            ])->toArray(),
        ]);

        // Préparer les données pivot (instrument_id => [track_index, track])
        $pivotData = [];
        foreach ($data['tracks'] as $index => $track) {
            $instrumentId = (int) $track['instrument_id'];
            $pivotData[$instrumentId] = [
                'track_index' => $index,
                'track'       => $track['name'], // ex: "P1.1"
            ];
        }

        // Attacher les instruments avec l'ordre des pistes
        $arrangement->instruments()->sync($pivotData);

        return redirect()
            ->route('arrangements.show', $arrangement)
            ->with('success', 'Arrangement créé avec succès.');
    }



}
