@extends('layouts.auth-layout')

@section('title', 'Inscription')

@section('content')
    <div class="auth-header">
        <h2><i class="bi bi-person-plus"></i> Créer un compte</h2>
        <p>Rejoignez la communauté LenSymphony</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label">Nom d'utilisateur</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" required value="{{ old('username') }}" placeholder="Votre nom" maxlength="50">
            @error('username')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required value="{{ old('email') }}" placeholder="votre@email.com" maxlength="255">
            @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="••••••••">
            <small class="form-text text-muted d-block mt-1">Min 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre</small>
            @error('password')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmez le mot de passe</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-auth">S'inscrire</button>
    </form>

    <div class="auth-links">
        <p>Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
    </div>
@endsection
