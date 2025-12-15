@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <section class="hero-section mb-5">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">
                <i class="bi bi-music-note-beamed"></i> Bienvenue sur LenSymphony
            </h1>
            <p class="lead mb-4">Découvrez et partagez vos partitions musicales et arrangements préférés</p>
            @guest
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-bold">S'inscrire</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg fw-bold">Se connecter</a>
                </div>
            @else
                <p class="lead">Bienvenue, {{ auth()->user()->username }}! 👋</p>
                <a href="{{ route('profile.show') }}" class="btn btn-light btn-lg fw-bold">Mon Profil</a>
            @endguest
        </div>
    </section>

    <!-- Partitions Section -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold">
                <i class="bi bi-music-note-beamed"></i> Partitions Récentes
            </h2>
            @auth
                <a href="{{ route('partitions.index') }}" class="btn btn-primary">
                    <i class="bi bi-list"></i> Voir toutes les partitions
                </a>
            @endauth
        </div>

        @php
            $partitions = \App\Models\Partition::orderBy('dateAjout', 'desc')->take(3)->get();
        @endphp

        @if($partitions->count() > 0)
            <div class="row g-4">
                @foreach($partitions as $partition)
                   {{-- <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-truncate" title="{{ $partition->titre }}">
                                    {{ $partition->titre }}
                                </h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="bi bi-person"></i> {{ $partition->compositeur }}
                                </p>
                                <p class="card-text small">
                                    <span class="badge bg-info">{{ $partition->genre }}</span>
                                    <span class="badge bg-secondary">{{ $partition->arrangements()->count() }} arrangements</span>
                                </p>
                                <p class="card-text text-muted small">
                                    <i class="bi bi-calendar"></i> {{ $partition->dateAjout->format('d/m/Y') }}
                                </p>
                            </div>
                            <div class="card-footer bg-light">
                                @auth
                                    <a href="{{ route('partitions.show', $partition) }}" class="btn btn-sm btn-primary w-100">
                                        <i class="bi bi-eye"></i> Voir
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary w-100">
                                        <i class="bi bi-lock"></i> Se connecter pour voir
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>--}}

                    <x-partition-card :partition="$partition" />
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucune partition pour le moment. Soyez le premier à en créer !
            </div>
        @endif
    </section>

    <!-- Features Section -->
    <section class="mb-5">
        <h2 class="text-center mb-5 fw-bold">Nos Fonctionnalités</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="display-4 text-primary mb-3">
                            <i class="bi bi-file-earmark-music"></i>
                        </div>
                        <h5 class="card-title fw-bold">Partitions</h5>
                        <p class="card-text text-muted">Accédez à une vaste collection de partitions musicales et explorez différents genres.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="display-4 text-primary mb-3">
                            <i class="bi bi-shuffle"></i>
                        </div>
                        <h5 class="card-title fw-bold">Arrangements</h5>
                        <p class="card-text text-muted">Découvrez des arrangements créatifs et innovants de vos morceaux préférés.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="display-4 text-primary mb-3">
                            <i class="bi bi-chat-heart"></i>
                        </div>
                        <h5 class="card-title fw-bold">Communauté</h5>
                        <p class="card-text text-muted">Commentez, likez et interagissez avec d'autres musiciens passionnés.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="mb-5">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="card-title fw-bold mb-4">À propos de LenSymphony</h2>
                <p class="lead text-muted mb-3">
                    LenSymphony est une plateforme dédiée aux passionnés de musique et aux musiciens professionnels.
                    Partagez vos partitions, découvrez des arrangements uniques et connectez-vous avec une communauté mondiale de musiciens.
                </p>
                <p class="text-muted">
                    Que vous soyez compositeur, arrangeur ou simple amateur de musique, LenSymphony offre un espace
                    pour célébrer la musique sous toutes ses formes.
                </p>
                <a href="{{ route('about') }}" class="btn btn-primary btn-lg mt-3">En savoir plus</a>
            </div>
        </div>
    </section>

    @auth
        @if(auth()->user()->isAdmin())
            <!-- Admin Section -->
            <section class="mb-5">
                <div class="card border-warning">
                    <div class="card-header bg-warning bg-opacity-10">
                        <h5 class="mb-0 text-warning fw-bold">
                            <i class="bi bi-shield-lock"></i> Panneau d'Administration
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Gérez les utilisateurs, les partitions et les arrangements de la plateforme.</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-warning">
                            <i class="bi bi-people"></i> Gérer les utilisateurs
                        </a>
                    </div>
                </div>
            </section>
        @endif
    @endauth
</div>
@endsection
