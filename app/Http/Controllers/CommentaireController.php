<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Like;
use App\Models\Arrangement;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    public function store(Request $request, Arrangement $arrangement)
    {
        $data = $request->validate([
            'titre'   => 'required|string|max:100',
            'note'    => 'required|integer|min:1|max:5',
            'contenu' => 'required|string|max:1000',
        ]);

        $user = auth()->user();

        if (Commentaire::where('arrangement_id', $arrangement->id)->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['contenu' => 'Vous avez déjà publié un commentaire pour cet arrangement.']);
        }

        Commentaire::create([
            'titre'         => $data['titre'],
            'note'          => $data['note'],
            'contenu'       => $data['contenu'],
            'arrangement_id' => $arrangement->id,
            'user_id'       => $user->id,
            'dateAjout'     => now(),
        ]);

        return back()->with('success', 'Commentaire ajouté.');
    }


    public function update(Request $request, Arrangement $arrangement, Commentaire $comment)
    {
        if ($comment->arrangement_id !== $arrangement->id) {
            abort(404);
        }

        $user = auth()->user();
        if ($user->id !== $comment->user_id && $user->role !== 'administrateur') {
            abort(403);
        }

        $data = $request->validate([
            'titre'   => 'required|string|max:100',
            'note'    => 'required|integer|min:1|max:5',
            'contenu' => 'required|string|max:1000',
        ]);

        $comment->titre = $data['titre'];
        $comment->note = $data['note'];
        $comment->contenu = $data['contenu'];
        $comment->dateAjout = now();
        $comment->save();

        return back()->with('success', 'Commentaire mis à jour.');
    }

    public function destroy(Arrangement $arrangement, Commentaire $comment)
    {
        if ($comment->arrangement_id !== $arrangement->id) {
            abort(404);
        }

        $user = auth()->user();
        if ($user->id !== $comment->user_id && $user->role !== 'administrateur') {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Commentaire supprimé.');
    }

    public function toggle(Request $request, Arrangement $arrangement, Commentaire $comment)
    {
        if ($comment->arrangement_id !== $arrangement->id) {
            abort(404);
        }

        $data = $request->validate([
            'type' => 'required|in:like,dislike',
        ]);

        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $existing = Like::where('user_id', $user->id)
            ->where('commentaire_id', $comment->id)
            ->first();

        if ($existing) {
            if ($existing->type === $data['type']) {
                // même type -> annuler
                $existing->delete();
            } else {
                // type différent -> basculer
                $existing->type = $data['type'];
                $existing->save();
            }
        } else {
            Like::create([
                'user_id'        => $user->id,
                'commentaire_id' => $comment->id,
                'type'           => $data['type'],
            ]);
        }

        return back();
    }
}
