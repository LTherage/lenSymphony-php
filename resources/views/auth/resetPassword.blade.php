@extends('layouts.auth-layout')


@section('title', 'Réinitialiser le mot de passe')


@section('content')
    <div class="auth-container">
        <h2 class="mb-4">Réinitialiser le mot de passe</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                    required value="{{ old('email', $request->email) }}" maxlength="255">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Nouveau mot de passe</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror" required>
                <small class="form-text text-muted">Minimum 8 caractères, une majuscule, une minuscule, un chiffre
                </small>
                @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                    required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Réinitialiser</button>
        </form>

        <p class="mt-4 text-center"><a href="{{ route('login') }}">Retour à la connexion</a></p>
    </div>
@endsection
