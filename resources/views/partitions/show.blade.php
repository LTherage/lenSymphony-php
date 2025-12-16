@extends('layouts.app')

@section('title', $partition->titre)

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show text-center">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Carte principale partition --}}
                <div class="card mb-4">
                    <div class="card-body p-4 p-lg-5">

                        {{-- Titre + badges --}}
                        <h1 class="fw-bold mb-3 text-center">
                            {{ $partition->titre }}
                        </h1>

                        <div class="d-flex justify-content-center gap-2 mb-4">
                            @if($partition->xml_path)
                                <span class="badge bg-success">
                                <i class="bi bi-file-earmark-music"></i> XML
                            </span>
                            @endif
                            @if($partition->pdf_path)
                                <span class="badge bg-danger">
                                <i class="bi bi-file-earmark-pdf"></i> PDF
                            </span>
                            @endif
                        </div>

                        {{-- Infos partition --}}
                        <div class="row mb-4 text-center text-md-start">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <p class="mb-1"><strong>Compositeur :</strong> {{ $partition->compositeur }}</p>
                                <p class="mb-1">
                                    <strong>Genre :</strong>
                                    <span class="badge bg-info">{{ $partition->genre }}</span>
                                </p>
                                <p class="mb-0">
                                    <strong>Date :</strong> {{ $partition->dateAjout->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Créateur :</strong> {{ $partition->utilisateur->username }}</p>
                                <p class="mb-0">
                                    <strong>Arrangements :</strong>
                                    <span class="badge bg-secondary">{{ $partition->arrangements()->count() }}</span>
                                </p>
                            </div>
                        </div>

                        {{-- Description --}}
                        @if($partition->description)
                            <hr>
                            <h5 class="fw-bold text-center text-md-start">Description</h5>
                            <p class="text-muted mb-0">{{ $partition->description }}</p>
                        @endif

                        <hr>

                        {{-- Boutons fichiers + actions partition --}}
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">

                            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                                @if($partition->xml_path)
                                    <a href="{{ asset('storage/' . $partition->xml_path) }}" target="_blank" class="btn btn-success">
                                        <i class="bi bi-download"></i> Télécharger le XML
                                    </a>
                                @endif
                                @if($partition->pdf_path)
                                    <a href="{{ asset('storage/' . $partition->pdf_path) }}" target="_blank" class="btn btn-danger">
                                        <i class="bi bi-download"></i> Télécharger le PDF
                                    </a>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap justify-content-center justify-content-md-end gap-2">
                                @auth
                                    @can('update', $partition)
                                        <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-warning">
                                            <i class="bi bi-pencil-square"></i> Modifier
                                        </a>
                                    @endcan

                                    @can('delete', $partition)
                                        {{-- Formulaire caché (fallback) --}}
                                        <form id="delete-partition-form" action="{{ route('partitions.destroy', $partition) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        {{-- Bouton qui ouvre le modal --}}
                                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deletePartitionModal">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </button>
                                    @endcan
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bouton créer arrangement --}}
                <div class="mb-4 text-center">
                    @can('create', App\Models\Arrangement::class)
                        <a href="{{ route('arrangements.create', ['partition' => $partition->id]) }}"
                           class="btn btn-lg px-4"
                           style="background:#a78bfa;color:white;">
                            <i class="bi bi-plus-circle"></i> Créer un arrangement
                        </a>
                    @endcan
                </div>

                {{-- Liste des arrangements --}}
                @if($partition->arrangements->count())
                    <div class="card">
                        <div class="card-header bg-light fw-bold text-center">
                            <i class="bi bi-shuffle"></i> Arrangements
                        </div>
                        <div class="card-body">
                            @foreach($partition->arrangements as $arrangement)
                                <div class="list-group-item list-group-item-action mb-3 rounded" style="border:1px solid #eee;">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $arrangement->titre }}</h6>
                                            <p class="mb-1 text-muted small">
                                                Créateur : {{ $arrangement->utilisateur->username }}
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted">
                                                {{ optional($arrangement->dateAjout)->format('Y-m-d H:i') ?? $arrangement->dateAjout }}
                                            </small>
                                        </div>
                                    </div>

                                    {{-- Boutons arrangement --}}
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        {{-- Voir la page show de l'arrangement --}}
                                        <a href="{{ route('arrangements.show', $arrangement) }}" class="btn btn-secondary btn-sm">
                                            Voir
                                        </a>

                                        @can('update', $arrangement)
                                            <a href="{{ route('arrangements.edit', $arrangement) }}" class="btn btn-warning btn-sm">
                                                Modifier
                                            </a>
                                        @endcan

                                        @can('delete', $arrangement)
                                            <form action="{{ route('arrangements.destroy', $arrangement) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Supprimer cet arrangement ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Supprimer</button>
                                            </form>
                                        @endcan

                                        {{-- Jouer : redirection vers le show si le player est dessus --}}
                                        <a href="{{ route('arrangements.show', $arrangement) }}" class="btn btn-primary btn-sm">
                                            Jouer
                                        </a>
                                    </div>

                                    {{-- Likes / Dislikes / Commentaires --}}
                                    <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
                                        <form action="{{ route('arrangements.likes.toggle', $arrangement) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="type" value="like">
                                            <button class="btn btn-outline-success btn-sm">
                                                <i class="bi bi-hand-thumbs-up"></i>
                                                <span class="badge bg-transparent text-success border ms-1">
                                                {{ $arrangement->likes()->where('type','like')->count() }}
                                            </span>
                                            </button>
                                        </form>

                                        <form action="{{ route('arrangements.likes.toggle', $arrangement) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="type" value="dislike">
                                            <button class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-hand-thumbs-down"></i>
                                                <span class="badge bg-transparent text-danger border ms-1">
                                                {{ $arrangement->likes()->where('type','dislike')->count() }}
                                            </span>
                                            </button>
                                        </form>

                                        <button class="btn btn-link btn-sm text-decoration-none"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#comments-{{ $arrangement->id }}">
                                            <i class="bi bi-chat-left-text"></i> Commentaires
                                            <span class="badge bg-secondary ms-1">
                                            {{ $arrangement->commentaires()->count() }}
                                        </span>
                                        </button>
                                    </div>

                                    {{-- Commentaires --}}
                                    <div class="collapse mt-3" id="comments-{{ $arrangement->id }}">
                                        @auth
                                            @php
                                                $existing = $arrangement->commentaires()->where('user_id', auth()->id())->first();
                                            @endphp

                                            @if(!$existing)
                                                <div class="card mb-3">
                                                    <div class="card-body">
                                                        <form action="{{ route('arrangements.comments.store', $arrangement) }}" method="POST">
                                                            @csrf
                                                            <div class="row g-2 align-items-center">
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
                                                                <div class="col-md-4 text-md-end text-center mt-2 mt-md-0">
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
                                                <div class="alert alert-info">
                                                    Vous avez déjà posté un commentaire. Utilisez « Modifier » pour mettre à jour votre avis.
                                                </div>
                                            @endif
                                        @else
                                            <div class="alert alert-secondary">
                                                <a href="{{ route('login') }}">Connectez-vous</a> pour poster un commentaire.
                                            </div>
                                        @endauth

                                        @php
                                            $comments = $arrangement->commentaires()->orderByDesc('dateAjout')->get();
                                        @endphp

                                        @forelse($comments as $comment)
                                            <div class="card mb-2">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="mb-1 fw-bold">
                                                                {{ $comment->titre }}
                                                                <small class="text-muted">— {{ $comment->note ?? '' }}/5</small>
                                                            </h6>
                                                            <p class="mb-1 text-muted small">
                                                                Par {{ $comment->utilisateur->username }}
                                                                — {{ \Carbon\Carbon::parse($comment->dateAjout)->format('d/m/Y H:i') }}
                                                            </p>
                                                        </div>
                                                        <div class="text-end">
                                                            @auth
                                                                @if(auth()->id() === $comment->user_id)
                                                                    <button class="btn btn-sm btn-outline-secondary me-1"
                                                                            onclick="toggleEdit({{ $comment->id }})">
                                                                        <i class="bi bi-pencil"></i> Modifier
                                                                    </button>

                                                                    <form action="{{ route('arrangements.comments.destroy', [$arrangement, $comment]) }}"
                                                                          method="POST"
                                                                          class="d-inline"
                                                                          onsubmit="return confirm('Supprimer définitivement ce commentaire ?');">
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

                                                    @auth
                                                        @if(auth()->id() === $comment->user_id)
                                                            <div id="edit-form-{{ $comment->id }}" class="mt-3" style="display:none;">
                                                                <form action="{{ route('arrangements.comments.update', [$arrangement, $comment]) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="row g-2 align-items-center">
                                                                        <div class="col-md-4">
                                                                            <input type="text" name="titre" class="form-control"
                                                                                   value="{{ $comment->titre }}" required maxlength="100">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="note" class="form-select" required>
                                                                                @for($i=5;$i>=1;$i--)
                                                                                    <option value="{{ $i }}" {{ ($comment->note == $i) ? 'selected' : '' }}>
                                                                                        {{ $i }} / 5
                                                                                    </option>
                                                                                @endfor
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4 text-md-end text-center mt-2 mt-md-0">
                                                                            <button class="btn btn-success">Enregistrer</button>
                                                                            <button type="button" class="btn btn-secondary"
                                                                                    onclick="toggleEdit({{ $comment->id }})">
                                                                                Annuler
                                                                            </button>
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
                                            <div class="alert alert-light mb-0 text-center">
                                                Aucun commentaire pour cet arrangement.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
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

    {{-- Modals --}}
    <div class="modal fade" id="deletePartitionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('partitions.destroy', $partition) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @if($partition->arrangements()->count() > 0)
                            <div class="alert alert-danger">
                                Impossible de supprimer : cette partition possède des arrangements associés.
                            </div>
                        @else
                            <p>
                                Vous êtes sur le point de supprimer définitivement la partition
                                <strong>{{ $partition->titre }}</strong>.
                            </p>
                            <p class="text-danger">
                                Cette opération est irréversible. Voulez-vous continuer ?
                            </p>
                        @endif

                        @if($errors->has('delete'))
                            <div class="alert alert-danger mt-2">{{ $errors->first('delete') }}</div>
                        @endif
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        @if($partition->arrangements()->count() > 0)
                            <button type="button" class="btn btn-danger" disabled>Impossible</button>
                        @else
                            <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="arrangementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Fonctionnalité en cours</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    Cette fonctionnalité sera disponible prochainement.
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="playerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lecteur audio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <audio controls style="width: 100%;">
                        <source src="#" type="audio/mpeg">
                        Votre navigateur ne supporte pas le lecteur audio.
                    </audio>
                </div>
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
