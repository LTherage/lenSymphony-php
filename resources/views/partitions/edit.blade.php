@extends('layouts.app')

@section('title', 'Modifier - ' . $partition->titre)

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Modifier la partition</h1>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('partitions.update', $partition) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label fw-bold">Titre</label>
                                <input type="text" name="titre" class="form-control" value="{{ old('titre', $partition->titre) }}" required maxlength="50">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Compositeur</label>
                                <input type="text" name="compositeur" class="form-control" value="{{ old('compositeur', $partition->compositeur) }}" required maxlength="50">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Genre</label>
                                <select name="genre" class="form-select" required>
                                    @foreach(['Classique','Jazz','Pop','Rock','Electronique','Symphonique','Ambient'] as $genre)
                                        <option value="{{ $genre }}" {{ old('genre', $partition->genre) === $genre ? 'selected' : '' }}>{{ $genre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" class="form-control" maxlength="500" rows="5">{{ old('description', $partition->description) }}</textarea>
                            </div>

                            <!-- Fichier XML -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Fichier XML</label>
                                @if($partition->xml_path)
                                    <p><i class="bi bi-file-earmark-music"></i>
                                        <a href="{{ asset('storage/' . $partition->xml_path) }}" target="_blank">Voir le fichier actuel</a></p>
                                @endif
                                <input type="file" name="xml_file" class="form-control" accept=".xml">
                                <small class="text-muted">Laisser vide pour conserver le fichier actuel</small>
                            </div>

                            <!-- Fichier PDF -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Fichier PDF</label>
                                @if($partition->pdf_path)
                                    <p><i class="bi bi-file-earmark-pdf"></i>
                                        <a href="{{ asset('storage/' . $partition->pdf_path) }}" target="_blank">Voir le fichier actuel</a></p>
                                @endif
                                <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                                <small class="text-muted">Laisser vide pour conserver le fichier actuel</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Enregistrer</button>
                                <a href="{{ route('partitions.show', $partition) }}" class="btn btn-secondary btn-lg">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
