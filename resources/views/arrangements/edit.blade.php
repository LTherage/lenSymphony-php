@extends('layouts.app')

@section('title', 'Modifier Arrangement')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Modifier l'arrangement</h1>
    <form method="POST" action="{{ route('arrangements.update', $arrangement) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" class="form-control" id="titre" name="titre" value="{{ old('titre', $arrangement->titre) }}" required>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $arrangement->date) }}">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
