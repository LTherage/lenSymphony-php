@extends('layouts.auth-layout')

@section('content')
    <div class="container mt-5">
        <h2>Connexion</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
                @error('password')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="btn btn-primary">Se connecter</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Accueil</a>
            </div>
        </form>
        <div class="mt-3">
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </div>
    </div>
@endsection
