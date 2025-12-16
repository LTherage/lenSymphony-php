@extends('layouts.app')

@section('title', 'Créer une partition')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="fw-bold mb-4">
                    <i class="bi bi-plus-circle"></i> Créer une partition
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
                        <form method="POST"
                              action="{{ route('partitions.store') }}"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-bold">Titre</label>
                                <input type="text" name="titre"
                                       class="form-control @error('titre') is-invalid @enderror"
                                       maxlength="50" required
                                       value="{{ old('titre') }}">
                                @error('titre')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Compositeur</label>
                                <input type="text" name="compositeur"
                                       class="form-control @error('compositeur') is-invalid @enderror"
                                       maxlength="50" required
                                       value="{{ old('compositeur') }}">
                                @error('compositeur')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Genre</label>
                                <select name="genre"
                                        class="form-select @error('genre') is-invalid @enderror"
                                        required>
                                    <option value="">-- Sélectionner --</option>
                                    @foreach(['Classique','Jazz','Pop','Rock','Electronique','Symphonique','Ambient'] as $genre)
                                        <option value="{{ $genre }}" {{ old('genre') === $genre ? 'selected' : '' }}>
                                            {{ $genre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('genre')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          maxlength="500"
                                          rows="5">{{ old('description') }}</textarea>
                                @error('description')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <!-- Fichier XML -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Fichier XML</label>
                                <input type="file" name="xml_file"
                                       class="form-control @error('xml_file') is-invalid @enderror"
                                       accept=".xml" required>
                                <small class="text-muted">Format accepté : .xml</small>
                                @error('xml_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <!-- Fichier PDF -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Fichier PDF (optionnel)</label>
                                <input type="file" name="pdf_file"
                                       class="form-control @error('pdf_file') is-invalid @enderror"
                                       accept=".pdf">
                                <small class="text-muted">Format accepté : .pdf</small>
                                @error('pdf_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-lg"></i> Créer
                                </button>
                                <a href="{{ route('partitions.index') }}" class="btn btn-secondary btn-lg">
                                    Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
