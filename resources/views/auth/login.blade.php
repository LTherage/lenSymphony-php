@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')
<h1 class="text-2xl mb-4">Connexion</h1>

@if(session('status'))
    <div class="mb-4 text-green-600">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label for="email">E‑mail</label>
        <input id="email" type="email" name="email" required autofocus value="{{ old('email') }}" class="w-full">
    </div>
    <div class="mb-3">
        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required class="w-full">
    </div>
    <div class="mb-3 flex items-center justify-between">
        <label><input type="checkbox" name="remember"> Se souvenir</label>
        <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
    </div>
    <button type="submit" class="w-full">Se connecter</button>
</form>

<p class="mt-4 text-sm">Pas encore de compte ? <a href="{{ route('register') }}">Inscription</a></p>
@endsection
