@extends('layouts.app')

@section('title', 'Créer un arrangement')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Créer un arrangement pour : {{ $partition->titre }}</h1>
        <form method="POST" action="{{ route('arrangements.store') }}">
            @csrf
            <input type="hidden" name="partition_id" value="{{ $partition->id }}">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre de l'arrangement</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>
            <!-- Ajoute d'autres champs nécessaires ici -->
            <button type="submit" class="btn btn-primary">Créer</button>
        </form>
    </div>
@endsection
