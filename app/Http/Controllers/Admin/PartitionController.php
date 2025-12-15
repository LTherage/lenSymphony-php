<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartitionController extends Controller
{
    // Affiche la liste
    public function index()
    {
        return response()->json(['message' => 'index partitions']);
    }

    // Formulaire de création
    public function create()
    {
        return response()->json(['message' => 'create partition form']);
    }

    // Enregistre une nouvelle partition
    public function store(Request $request)
    {
        // valider et créer ici
        return response()->json(['message' => 'store partition'], 201);
    }

    // Affiche une partition
    public function show($id)
    {
        return response()->json(['message' => "show partition {$id}"]);
    }

    // Formulaire d'édition
    public function edit($id)
    {
        return response()->json(['message' => "edit partition {$id}"]);
    }

    // Met à jour une partition
    public function update(Request $request, $id)
    {
        // valider et mettre à jour ici
        return response()->json(['message' => "update partition {$id}"]);
    }

    // Supprime une partition
    public function destroy($id)
    {
        return response()->json(['message' => "destroy partition {$id}"], 204);
    }
}
