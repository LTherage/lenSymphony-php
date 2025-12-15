@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h2>Connexion</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Pseudo</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus>
                @error('name')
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

            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <div class="mt-3">
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </div>
    </div>
@endsection
