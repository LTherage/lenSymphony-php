@extends('layouts.app')

@section('title', $partition->titre)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <a href="{{ route('home') }}" class="btn btn-secondary mb-4">
                <i class="bi bi-arrow-left"></i> Retour
            </a>

            <div class="d-flex gap-2 mb-3">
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
                    {{-- Utilisateur non authentifié -> rediriger vers login pour créer --}}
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
                        {{-- Duplicate action buttons (visible) --}}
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
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <h6 class="mb-1 fw-bold">{{ $arrangement->titre }}</h6>
                                        <small class="text-muted">{{ optional($arrangement->dateAjout)->format('Y-m-d H:i') ?? $arrangement->dateAjout }}</small>
                                    </div>
                                    <p class="mb-1 text-muted small">Créateur: {{ $arrangement->utilisateur->username }}</p>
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
@endsection
