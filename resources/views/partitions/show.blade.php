@extends('layouts.app')

@section('title', $partition->titre)

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">

                <a href="{{ route('partitions.index') }}" class="btn btn-secondary mb-4">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card mb-4">
                    <div class="card-body p-5">
                        <h1 class="fw-bold mb-4">
                            {{ $partition->titre }}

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
                        </h1>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Compositeur :</strong> {{ $partition->compositeur }}</p>
                                <p><strong>Genre :</strong> <span class="badge bg-info">{{ $partition->genre }}</span></p>
                                <p><strong>Date :</strong> {{ $partition->dateAjout->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Créateur :</strong> {{ $partition->utilisateur->username }}</p>
                                <p><strong>Arrangements :</strong> <span class="badge bg-secondary">{{ $partition->arrangements()->count() }}</span></p>
                            </div>
                        </div>

                        @if($partition->description)
                            <hr>
                            <h5 class="fw-bold">Description</h5>
                            <p class="text-muted">{{ $partition->description }}</p>
                        @endif

                        <hr>

                        <div class="d-flex gap-2 flex-wrap">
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

                            @can('update', $partition)
                                <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil-square"></i> Modifier
                                </a>
                            @endcan

                            @can('delete', $partition)
                                <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Supprimer cette partition ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>

                {{-- Arrangements --}}
                <div class="mb-3">
                    @can('create', App\Models\Arrangement::class)
                        <a href="{{ route('arrangements.create', ['partition' => $partition->id]) }}" class="btn btn-lg" style="background:#a78bfa;color:white;">
                            <i class="bi bi-plus-circle"></i> Créer un arrangement
                        </a>
                    @endcan
                </div>

                @if($partition->arrangements->count())
                    <div class="card">
                        <div class="card-header bg-light fw-bold"><i class="bi bi-shuffle"></i> Arrangements</div>
                        <div class="card-body">
                            @foreach($partition->arrangements as $arrangement)
                                <div class="border rounded p-3 mb-3">
                                    <h6 class="fw-bold mb-1">{{ $arrangement->titre }}</h6>
                                    <p class="small text-muted mb-2">Par {{ $arrangement->utilisateur->username }}</p>
                                    <div class="d-flex gap-2">
                                        @can('update', $arrangement)
                                            <a href="{{ route('arrangements.edit', $arrangement) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        @endcan
                                        @can('delete', $arrangement)
                                            <form action="{{ route('arrangements.destroy', $arrangement) }}" method="POST" onsubmit="return confirm('Supprimer cet arrangement ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Supprimer</button>
                                            </form>
                                        @endcan
                                        <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#arrangementModal">Voir</button>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#playerModal">Jouer</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-info text-center"><i class="bi bi-info-circle"></i> Aucun arrangement pour cette partition</div>
                @endif

            </div>
        </div>
    </div>

    {{-- Modals placeholder --}}
    <div class="modal fade" id="arrangementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Fonctionnalité en cours</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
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
@endsection
