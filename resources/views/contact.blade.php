@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <section class="hero-section mb-5">
        <h1 class="display-4 fw-bold mb-3"><i class="bi bi-envelope"></i> Nous contacter</h1>
        <p class="lead">Nous aimerions entendre parler de vous!</p>
    </section>

    <div class="row g-4">
        <!-- Contact Info -->
        <div class="col-md-4">
            <div class="card h-100 mb-4">
                <div class="card-body text-center">
                    <div class="display-5 text-primary mb-3"><i class="bi bi-envelope"></i></div>
                    <h5 class="card-title fw-bold">Email</h5>
                    <p class="card-text text-muted">contact@lensymphony.com</p>
                </div>
            </div>

            <div class="card h-100 mb-4">
                <div class="card-body text-center">
                    <div class="display-5 text-primary mb-3"><i class="bi bi-telephone"></i></div>
                    <h5 class="card-title fw-bold">Téléphone</h5>
                    <p class="card-text text-muted">+33 1 23 45 67 89</p>
                </div>
            </div>

            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="display-5 text-primary mb-3"><i class="bi bi-geo-alt"></i></div>
                    <h5 class="card-title fw-bold">Localisation</h5>
                    <p class="card-text text-muted">Paris, France</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-5">
                    <h2 class="card-title fw-bold mb-4">Envoyez-nous un message</h2>

                    <form>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Votre nom</label>
                                <input type="text" class="form-control" id="name" placeholder="Jean Dupont" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Votre email</label>
                                <input type="email" class="form-control" id="email" placeholder="jean@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet</label>
                            <input type="text" class="form-control" id="subject" placeholder="Objet de votre message" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="6" placeholder="Votre message..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-send"></i> Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <section class="mt-5">
        <h2 class="fw-bold text-center mb-5">Questions Fréquentes</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Comment créer un compte ?</h5>
                        <p class="card-text text-muted">
                            Cliquez sur le bouton "S'inscrire" en haut de la page et remplissez le formulaire avec vos informations.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Est-ce gratuit ?</h5>
                        <p class="card-text text-muted">
                            Oui, LenSymphony est complètement gratuit. Rejoignez-nous dès maintenant !
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Comment signaler un contenu ?</h5>
                        <p class="card-text text-muted">
                            Vous pouvez nous envoyer un email ou utiliser le formulaire de contact ci-dessus.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Puis-je modifier mon profil ?</h5>
                        <p class="card-text text-muted">
                            Oui, accédez à "Mon Profil" dans le menu utilisateur pour modifier vos informations.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg"><i class="bi bi-house"></i> Retour à l'accueil</a>
    </div>
</div>
@endsection
