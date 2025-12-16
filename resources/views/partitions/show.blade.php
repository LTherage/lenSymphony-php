<!-- resources/views/partitions/show.blade.php -->
@extends('layouts.app')

@section('title', $partition->titre)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <a href="{{ route('home') }}" class="btn btn-secondary mb-4">
                <i class="bi bi-arrow-left"></i> Retour
            </a>

            <div class="d-flex gap-2 mb-3 flex-wrap">
                {{-- Créer --}}
                @auth
                    @can('create', App\Models\Partition::class)
                        <a href="{{ route('partitions.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Créer
                        </a>
                    @else
                        <button class="btn btn-primary disabled" aria-disabled="true" title="Permission requise">
                            <i class="bi bi-plus-lg"></i> Créer
                        </button>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" title="Connectez-vous pour créer">
                        <i class="bi bi-plus-lg"></i> Créer
                    </a>
                @endauth

                {{-- Modifier --}}
                @auth
                    @can('update', $partition)
                        <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square"></i> Modifier
                        </a>
                    @else
                        <button class="btn btn-warning disabled" aria-disabled="true" title="Permission requise">
                            <i class="bi bi-pencil-square"></i> Modifier
                        </button>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="btn btn-warning" title="Connectez-vous pour modifier">
                        <i class="bi bi-pencil-square"></i> Modifier
                    </a>
                @endauth

                {{-- Supprimer --}}
                @auth
                    @can('delete', $partition)
                        <form method="POST" action="{{ route('partitions.destroy', $partition) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette partition ?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    @else
                        <button class="btn btn-danger disabled" aria-disabled="true" title="Permission requise">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="btn btn-danger" title="Connectez-vous pour supprimer">
                        <i class="bi bi-trash"></i> Supprimer
                    </a>
                @endauth
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-body p-5">
                    <h1 class="fw-bold mb-4">{{ $partition->titre }}</h1>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="bi bi-person"></i> Compositeur:</strong> {{ $partition->compositeur }}
                            </p>
                            <p class="mb-2">
                                <strong><i class="bi bi-tag"></i> Genre:</strong>
                                <span class="badge bg-info">{{ $partition->genre }}</span>
                            </p>
                            <p class="mb-2">
                                <strong><i class="bi bi-calendar"></i> Date d'ajout:</strong> {{ $partition->dateAjout->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="bi bi-shuffle"></i> Arrangements:</strong>
                                <span class="badge bg-secondary">{{ $partition->arrangements()->count() }}</span>
                            </p>
                            <p class="mb-2">
                                <strong><i class="bi bi-person-check"></i> Créateur:</strong> {{ $partition->utilisateur->username }}
                            </p>
                        </div>
                    </div>

                    @if($partition->description)
                        <hr>
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2">Description</h5>
                            <p class="text-muted">{{ $partition->description }}</p>
                        </div>
                    @endif

                    <hr>

                    <div class="d-flex gap-2">
                        @auth
                            @can('update', $partition)
                                <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil-square"></i> Modifier
                                </a>
                            @else
                                <button class="btn btn-warning disabled" aria-disabled="true" title="Permission requise">
                                    <i class="bi bi-pencil-square"></i> Modifier
                                </button>
                            @endcan

                            @can('delete', $partition)
                                <form
                                    action="{{ route('partitions.destroy', $partition) }}"
                                    method="POST"
                                    class="d-inline-block"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette partition ?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            @endcan

                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning" title="Connectez-vous pour modifier">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-danger" title="Connectez-vous pour supprimer">
                                <i class="bi bi-trash"></i> Supprimer
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- BOUTON AJOUTER ARRANGEMENT --}}
            <div class="mb-3">
                @can('create', App\Models\Arrangement::class)
                    <a href="{{ route('arrangements.create', ['partition' => $partition->id]) }}" class="btn btn-lg" style="background:#a78bfa; color:white;">
                        <i class="bi bi-plus-circle"></i> Créer un arrangement
                    </a>
                @endcan
            </div>

            @if($partition->arrangements()->count() > 0)
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-shuffle"></i> Arrangements
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            @foreach($partition->arrangements as $arrangement)
                                <div class="list-group-item list-group-item-action mb-2 rounded" style="border:1px solid #eee;">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $arrangement->titre }}</h6>
                                            <p class="mb-1 text-muted small">Créateur: {{ $arrangement->utilisateur->username }}</p>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted">{{ optional($arrangement->dateAjout)->format('Y-m-d H:i') ?? $arrangement->dateAjout }}</small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 mt-2">
                                        {{-- Modifier arrangement --}}
                                        @can('update', $arrangement)
                                            <a href="{{ route('arrangements.edit', $arrangement) }}" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i> Modifier
                                            </a>
                                        @endcan
                                        {{-- Supprimer arrangement --}}
                                        @can('delete', $arrangement)
                                            <form action="{{ route('arrangements.destroy', $arrangement) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet arrangement ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i> Supprimer
                                                </button>
                                            </form>
                                        @endcan
                                    </div>

                                    {{-- Likes / Dislikes --}}
                                    <div class="mt-3 d-flex align-items-center gap-2">
                                        {{-- NOTE: adapter les routes et la colonne "type" ou "value" selon votre modèle Like --}}
                                        <form action="{{ route('arrangements.likes.toggle', $arrangement) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="type" value="like">
                                            <button class="btn btn-outline-success btn-sm">
                                                <i class="bi bi-hand-thumbs-up"></i>
                                                <span class="badge bg-transparent text-success border ms-1">
                                                    {{ $arrangement->likes()->where('type','like')->count() }}
                                                </span>
                                            </button>
                                        </form>

                                        <form action="{{ route('arrangements.likes.toggle', $arrangement) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="type" value="dislike">
                                            <button class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-hand-thumbs-down"></i>
                                                <span class="badge bg-transparent text-danger border ms-1">
                                                    {{ $arrangement->likes()->where('type','dislike')->count() }}
                                                </span>
                                            </button>
                                        </form>

                                        <button class="btn btn-link btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#comments-{{ $arrangement->id }}">
                                            <i class="bi bi-chat-left-text"></i> Commentaires
                                            <span class="badge bg-secondary ms-1">{{ $arrangement->commentaires()->count() }}</span>
                                        </button>
                                    </div>

                                    {{-- SECTION COMMENTAIRES --}}
                                    <div class="collapse mt-3" id="comments-{{ $arrangement->id }}">
                                        {{-- Formulaire d'ajout si utilisateur connecté et n'a pas déjà commenté --}}
                                        @auth
                                            @php
                                                $existing = $arrangement->commentaires()->where('user_id', auth()->id())->first();
                                            @endphp

                                            @if(!$existing)
                                                <div class="card mb-3">
                                                    <div class="card-body">
                                                        <form action="{{ route('arrangements.comments.store', $arrangement) }}" method="POST">
                                                            @csrf
                                                            <div class="row g-2">
                                                                <div class="col-md-4">
                                                                    <input type="text" name="titre" class="form-control" placeholder="Titre" required maxlength="100">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <select name="note" class="form-select" required>
                                                                        <option value="">Note</option>
                                                                        @for($i=5;$i>=1;$i--)
                                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                                        @endfor
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 text-end">
                                                                    <button class="btn btn-primary">Publier</button>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2">
                                                                <textarea name="contenu" class="form-control" rows="3" maxlength="500" placeholder="Votre commentaire (max 500 caractères)" required></textarea>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert alert-info">Vous avez déjà posté un commentaire. Utilisez "Modifier" pour mettre à jour votre avis.</div>
                                            @endif
                                        @else
                                            <div class="alert alert-secondary">
                                                <a href="{{ route('login') }}">Connectez-vous</a> pour poster un commentaire.
                                            </div>
                                        @endauth

                                        {{-- Liste des commentaires triée par date desc --}}
                                        @php
                                            $comments = $arrangement->commentaires()->orderByDesc('dateAjout')->get();
                                        @endphp

                                        @forelse($comments as $comment)
                                            <div class="card mb-2">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h6 class="mb-1 fw-bold">{{ $comment->titre }} <small class="text-muted">— {{ $comment->note ?? '' }}/5</small></h6>
                                                            <p class="mb-1 text-muted small">
                                                                Par {{ $comment->utilisateur->username }} — {{ \Carbon\Carbon::parse($comment->dateAjout)->format('d/m/Y H:i') }}
                                                            </p>
                                                        </div>
                                                        <div class="text-end">
                                                            @auth
                                                                @if(auth()->id() === $comment->user_id)
                                                                    <button class="btn btn-sm btn-outline-secondary me-1" onclick="toggleEdit({{ $comment->id }})">
                                                                        <i class="bi bi-pencil"></i> Modifier
                                                                    </button>

                                                                    <form action="{{ route('arrangements.comments.destroy', [$arrangement, $comment]) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer définitivement ce commentaire ?');">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button class="btn btn-sm btn-outline-danger">
                                                                            <i class="bi bi-trash"></i> Supprimer
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            @endauth
                                                        </div>
                                                    </div>

                                                    <p class="mt-2 mb-0 text-muted">{{ $comment->contenu }}</p>

                                                    {{-- Formulaire d'édition (caché) --}}
                                                    @auth
                                                        @if(auth()->id() === $comment->user_id)
                                                            <div id="edit-form-{{ $comment->id }}" class="mt-3" style="display:none;">
                                                                <form action="{{ route('arrangements.comments.update', [$arrangement, $comment]) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="row g-2">
                                                                        <div class="col-md-4">
                                                                            <input type="text" name="titre" class="form-control" value="{{ $comment->titre }}" required maxlength="100">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="note" class="form-select" required>
                                                                                @for($i=5;$i>=1;$i--)
                                                                                    <option value="{{ $i }}" {{ ($comment->note == $i) ? 'selected' : '' }}>{{ $i }} / 5</option>
                                                                                @endfor
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4 text-end">
                                                                            <button class="btn btn-success">Enregistrer</button>
                                                                            <button type="button" class="btn btn-secondary" onclick="toggleEdit({{ $comment->id }})">Annuler</button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mt-2">
                                                                        <textarea name="contenu" class="form-control" rows="3" maxlength="500" required>{{ $comment->contenu }}</textarea>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    @endauth
                                                </div>
                                            </div>
                                        @empty
                                            <div class="alert alert-light mb-0">Aucun commentaire pour cet arrangement.</div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Aucun arrangement pour cette partition
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleEdit(id) {
    const el = document.getElementById('edit-form-' + id);
    if (!el) return;
    el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'block' : 'none';
}
</script>
@endsection
