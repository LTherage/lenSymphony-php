@extends('layouts.app')

@section('title', 'À propos de LenSymphony')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <section class="hero-section mb-5">
        <h1 class="display-4 fw-bold mb-3"><i class="bi bi-info-circle"></i> À propos de LenSymphony</h1>
        <p class="lead">Découvrez la plateforme qui unit les musiciens du monde entier</p>
    </section>

    <!-- Main Content -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3"><i class="bi bi-book"></i> Notre Mission</h5>
                    <p class="card-text text-muted">
                        LenSymphony a été créée avec une vision simple : créer une plateforme ouverte où les musiciens,
                        compositeurs et arrangeurs peuvent partager leurs créations avec le monde entier. Nous croyons que
                        la musique n'a pas de frontières et que la collaboration enrichit l'art musical.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3"><i class="bi bi-star"></i> Notre Vision</h5>
                    <p class="card-text text-muted">
                        Nous rêvons d'un monde où chaque musicien peut trouver l'inspiration, partager son talent et
                        collaborer avec d'autres passionnés. LenSymphony est le pont qui relie les créateurs musicaux
                        et permet aux amateurs de découvrir des trésors musicaux.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <section class="mb-5">
        <h2 class="fw-bold text-center mb-5">Nos Valeurs</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="display-5 text-primary mb-3"><i class="bi bi-heart"></i></div>
                        <h5 class="card-title fw-bold">Passion</h5>
                        <p class="card-text text-muted">Nous sommes passionnés par la musique et nous voulons partager cette passion avec vous.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="display-5 text-primary mb-3"><i class="bi bi-people"></i></div>
                        <h5 class="card-title fw-bold">Communauté</h5>
                        <p class="card-text text-muted">Ensemble, nous créons une communauté bienveillante et collaborative.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="display-5 text-primary mb-3"><i class="bi bi-lightbulb"></i></div>
                        <h5 class="card-title fw-bold">Innovation</h5>
                        <p class="card-text text-muted">Nous innovons constamment pour offrir la meilleure expérience possible.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="card mb-5">
        <div class="card-body p-5">
            <h2 class="fw-bold mb-4">Qui sommes-nous ?</h2>
            <p class="text-muted mb-3">
                LenSymphony a été fondée par une équipe de musiciens et de développeurs passionnés qui rêvaient d'une
                plateforme dédiée au partage musical. Notre équipe travaille sans relâche pour améliorer continuellement
                l'expérience utilisateur et ajouter de nouvelles fonctionnalités.
            </p>
            <p class="text-muted">
                Que vous soyez un compositeur amateur ou professionnel, un arrangeur talentueux ou simplement un amateur
                de musique, LenSymphony est votre espace pour briller, apprendre et partager votre amour de la musique.
            </p>
        </div>
    </section>

    <div class="text-center">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg"><i class="bi bi-house"></i> Retour à l'accueil</a>
    </div>
</div>
@endsection
