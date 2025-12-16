@extends('layouts.app')

@section('title', 'Modifier - ' . $partition->titre)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="fw-bold mb-4">
                <i class="bi bi-pencil-square"></i> Modifier: {{ $partition->titre }}
            </h1>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body p-5">
                    <form method="POST" action="{{ route('partitions.update', $partition) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="titre" class="form-label fw-bold">Titre</label>
                            <input type="text" class="form-control @error('titre') is-invalid @enderror"
                                   id="titre" name="titre" required maxlength="50" value="{{ old('titre', $partition->titre) }}"
                                   placeholder="Titre de la partition">
                            @error('titre')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="compositeur" class="form-label fw-bold">Compositeur</label>
                            <input type="text" class="form-control @error('compositeur') is-invalid @enderror"
                                   id="compositeur" name="compositeur" required maxlength="50" value="{{ old('compositeur', $partition->compositeur) }}"
                                   placeholder="Nom du compositeur">
                            @error('compositeur')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="genre" class="form-label fw-bold">Genre</label>
                            <select class="form-select @error('genre') is-invalid @enderror" id="genre" name="genre" required>
                                <option value="">-- Sélectionner un genre --</option>
                                <option value="Classique" {{ old('genre', $partition->genre) === 'Classique' ? 'selected' : '' }}>Classique</option>
                                <option value="Jazz" {{ old('genre', $partition->genre) === 'Jazz' ? 'selected' : '' }}>Jazz</option>
                                <option value="Pop" {{ old('genre', $partition->genre) === 'Pop' ? 'selected' : '' }}>Pop</option>
                                <option value="Rock" {{ old('genre', $partition->genre) === 'Rock' ? 'selected' : '' }}>Rock</option>
                                <option value="Electronique" {{ old('genre', $partition->genre) === 'Electronique' ? 'selected' : '' }}>Electronique</option>
                                <option value="Symphonique" {{ old('genre', $partition->genre) === 'Symphonique' ? 'selected' : '' }}>Symphonique</option>
                                <option value="Ambient" {{ old('genre', $partition->genre) === 'Ambient' ? 'selected' : '' }}>Ambient</option>
                            </select>
                            @error('genre')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description (optionnel)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="5" maxlength="500"
                                      placeholder="Décrivez votre partition...">{{ old('description', $partition->description) }}</textarea>
                            <small class="text-muted d-block mt-2">
                                <span id="charCount">{{ strlen(old('description', $partition->description ?? '')) }}</span> / 500 caractères
                            </small>
                            @error('description')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-lg"></i> Enregistrer les modifications
                            </button>
                            <a href="{{ route('partitions.show', $partition) }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-lg"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('description');
    const charCount = document.getElementById('charCount');

    textarea.addEventListener('input', function() {
        charCount.textContent = this.value.length;
    });
});
</script>
@endsection
