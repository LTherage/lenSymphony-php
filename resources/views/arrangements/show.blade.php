@extends('layouts.app')

@section('title', 'Détail Arrangement')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Arrangement : {{ $arrangement->titre ?? $arrangement->title }}</h1>
    <ul>
        <li><strong>Titre :</strong> {{ $arrangement->titre ?? $arrangement->title }}</li>
        <li><strong>Date :</strong> {{ $arrangement->date ?? $arrangement->created_at }}</li>
        <li><strong>Partition :</strong> {{ $arrangement->partition->titre ?? '-' }}</li>
        <li><strong>Créateur :</strong> {{ $arrangement->utilisateur->username ?? '-' }}</li>
    </ul>
    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Retour</a>
</div>
@endsection
