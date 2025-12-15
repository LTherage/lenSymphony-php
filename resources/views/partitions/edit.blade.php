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
@extends('layouts.app')

@section('title', 'Partitions')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold"><i class="bi bi-music-note-beamed"></i> Partitions</h1>
        @can('create', \App\Models\Partition::class)
            <a href="{{ route('partitions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Créer une partition
            </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($partitions->count() > 0)
        <div class="row g-4">
            @foreach($partitions as $partition)
                <div class="col-md-6 col-lg-4">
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
                            @if($partition->description)
                                <p class="card-text text-muted small">{{ Str::limit($partition->description, 100) }}</p>
                            @endif
                        </div>
                        <div class="card-footer bg-light">
                            <div class="d-flex gap-2">
                                <a href="{{ route('partitions.show', $partition) }}" class="btn btn-sm btn-primary flex-grow-1">
                                    <i class="bi bi-eye"></i> Voir
                                </a>
                                @can('update', $partition)
                                    <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan
                                @can('delete', $partition)
                                    <form method="POST" action="{{ route('partitions.destroy', $partition) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $partitions->links() }}
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle display-4 d-block mb-3"></i>
            <h5>Aucune partition disponible</h5>
            <p class="text-muted">Il n'y a pas encore de partitions. Soyez le premier à en créer !</p>
            @can('create', \App\Models\Partition::class)
                <a href="{{ route('partitions.create') }}" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Créer une partition
                </a>
            @endcan
        </div>
    @endif
</div>
@endsection

