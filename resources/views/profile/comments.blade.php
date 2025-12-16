@extends('layouts.app')

@section('title', 'Mes commentaires')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">

            <a href="{{ route('profile.show') }}" class="btn btn-secondary mb-4">
                <i class="bi bi-arrow-left"></i> Retour au profil
            </a>

            <h1 class="fw-bold mb-4">Mes commentaires</h1>

            @if($comments->isEmpty())
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Vous n'avez pas encore publié de commentaires.
                </div>
            @endif

            @foreach($comments as $comment)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">
                                    <a href="{{ route('arrangements.show', $comment->arrangement) }}" class="text-decoration-none">
                                        <i class="bi bi-music-note-list"></i> {{ $comment->arrangement->titre ?? 'Arrangement' }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    Publié le
                                    {{ optional($comment->dateAjout)->format('d/m/Y H:i') ?? $comment->dateAjout }}
                                </small>
                            </div>

                            <div class="text-end">
                                <span class="badge bg-secondary">
                                    <i class="bi bi-hand-thumbs-up"></i> {{ $comment->likes_count ?? 0 }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-3 comment-content" id="comment-content-{{ $comment->id }}">
                            <p class="mb-2">{{ $comment->contenu }}</p>
                        </div>

                        {{-- Edit form (hidden) --}}
                        <form method="POST"
                              action="{{ route('arrangements.comments.update', ['arrangement' => $comment->arrangement_id, 'comment' => $comment->id]) }}"
                              class="edit-form d-none"
                              id="edit-form-{{ $comment->id }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <textarea name="contenu" class="form-control" rows="3" required maxlength="1000">{{ old('contenu', $comment->contenu) }}</textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-check-lg"></i> Enregistrer</button>
                                <button type="button" class="btn btn-sm btn-secondary cancel-edit" data-id="{{ $comment->id }}"><i class="bi bi-x-lg"></i> Annuler</button>
                            </div>
                        </form>

                        <div class="d-flex gap-2 mt-3">
                            {{-- Edit toggle (seul auteur ou admin) --}}
                            @if(Auth::id() === $comment->user_id || (Auth::user() && Auth::user()->role === 'administrateur'))
                                <button type="button" class="btn btn-sm btn-outline-primary toggle-edit" data-id="{{ $comment->id }}">
                                    <i class="bi bi-pencil-square"></i> Modifier
                                </button>

                                <form method="POST"
                                      action="{{ route('arrangements.comments.destroy', ['arrangement' => $comment->arrangement_id, 'comment' => $comment->id]) }}"
                                      onsubmit="return confirm('Confirmer la suppression de ce commentaire ?');"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            @endif

                            {{-- Like / Dislike --}}
                            @auth
                                <form method="POST" action="{{ route('arrangements.likes.toggle', ['arrangement' => $comment->arrangement_id, 'comment' => $comment->id]) }}">
                                    @csrf
                                    <input type="hidden" name="type" value="like">
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-hand-thumbs-up"></i> Like
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('arrangements.likes.toggle', ['arrangement' => $comment->arrangement_id, 'comment' => $comment->id]) }}">
                                    @csrf
                                    <input type="hidden" name="type" value="dislike">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-hand-thumbs-down"></i> Dislike
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Connectez-vous pour réagir</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $comments->links() }}
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-edit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.dataset.id;
            var form = document.getElementById('edit-form-' + id);
            var content = document.getElementById('comment-content-' + id);
            if (form.classList.contains('d-none')) {
                form.classList.remove('d-none');
                content.classList.add('d-none');
            } else {
                form.classList.add('d-none');
                content.classList.remove('d-none');
            }
        });
    });

    document.querySelectorAll('.cancel-edit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.dataset.id;
            var form = document.getElementById('edit-form-' + id);
            var content = document.getElementById('comment-content-' + id);
            form.classList.add('d-none');
            content.classList.remove('d-none');
        });
    });
});
</script>
@endsection<?php
