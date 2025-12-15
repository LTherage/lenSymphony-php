@extends('layouts.auth-layout')

@section('title', 'Vérifier votre email')

@section('content')
    <div class="auth-container">
        <h2 class="mb-4">Vérifiez votre email</h2>

        <p class="mb-3">Un lien de vérification a été envoyé à votre adresse email. Veuillez vérifier votre boîte de réception et cliquer sur le lien pour confirmer votre inscription.</p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-100 mb-3">Renvoyer le lien de vérification</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary w-100">Déconnexion</button>
        </form>
    </div>
@endsection

