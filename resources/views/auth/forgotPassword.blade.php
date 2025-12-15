@extends('layouts.auth-layout')


@section('title', 'Mot de passe oublié')


@section('content')
    <div class="auth-container">
        <h2 class="mb-4">Réinitialiser votre mot de passe</h2>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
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

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                    required autofocus value="{{ old('email') }}" maxlength="255">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary w-100">Envoyer le lien de réinitialisation</button>
        </form>

        <p class="mt-4 text-center"><a href="{{ route('login') }}">Retour à la connexion</a></p>
    </div>
@endsection
