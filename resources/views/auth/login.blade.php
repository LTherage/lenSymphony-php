@extends('layouts.auth-layout')

@section('title', 'Connexion')

@section('content')
    <div class="auth-header">
        <h2><i class="bi bi-music-note-beamed"></i> Connexion</h2>
        <p>Connectez-vous à votre compte LenSymphony</p>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" required autofocus value="{{ old('email') }}" placeholder="votre@email.com">
            @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="••••••••">
            @error('password')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label class="form-check-label" for="remember">Se souvenir de moi</label>
        </div>
        <button type="submit" class="btn btn-auth">Se connecter</button>
    </form>

    <div class="auth-links">
        <p class="mb-2"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
        <p>Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a></p>
    </div>
@endsection
