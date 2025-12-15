<footer class="text-center py-5 mt-auto">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4">
                <h5 class="mb-3"><i class="bi bi-music-note-beamed"></i> LenSymphony</h5>
                <p class="text-muted small">Plateforme de partage de partitions musicales et d'arrangements.</p>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Navigation</h5>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('home') }}" class="text-muted text-decoration-none">Accueil</a></li>
                    <li><a href="{{ route('about') }}" class="text-muted text-decoration-none">À propos</a></li>
                    <li><a href="{{ route('contact') }}" class="text-muted text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Suivez-nous</h5>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="text-muted"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
        <hr class="my-3">
        <p class="mb-0 text-muted small">&copy; {{ date('Y') }} LenSymphony. Tous droits réservés.</p>
    </div>
</footer>
