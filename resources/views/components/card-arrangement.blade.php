<div class="border rounded p-3 mb-3">
    <h6 class="fw-bold mb-1">{{ $arrangement->titre }}</h6>
    <p class="small text-muted mb-2">Par {{ $arrangement->utilisateur->username }}</p>

    <div class="d-flex gap-2">
        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal-fonctionnalite">
            Voir
        </button>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modal-audio">
            Jouer
        </button>
    </div>
</div>
