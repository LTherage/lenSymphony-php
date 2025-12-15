@extends('layouts.app')


@section('title', 'Mot de passe oublié')


@section('content')
    <h2>Mot de passe oublié</h2>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" name="email" id="email" class="form-control" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer le lien de réinitialisation</button>
    </form>
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
@endsection

