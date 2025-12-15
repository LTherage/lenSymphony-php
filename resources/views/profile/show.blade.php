@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl mb-4">Profil utilisateur</h2>

    <p><strong>Nom :</strong> {{ $user->name }}</p>
    <p><strong>E‑mail :</strong> {{ $user->email }}</p>
    <p><strong>Rôle :</strong> {{ $user->role }}</p>

    @if($user->avatar)
        <div class="mt-4"><img src="{{ asset('storage/' . $user->avatar) }}" alt="avatar" class="w-24 h-24 rounded-full"></div>
    @endif

    <div class="mt-4">
        <a href="{{ route('profile.edit') }}" class="button">Modifier le profil</a>
    </div>
</div>
@endsection
