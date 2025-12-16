@extends('layouts.app')

@section('title', 'Partitions')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold"><i class="bi bi-music-note-list"></i> Partitions</h1>

            @auth
                @can('create', App\Models\Partition::class)
                    <a href="{{ route('partitions.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Nouvelle partition
                    </a>
                @endcan
            @endauth
        </div>

        {{-- Formulaire de filtre --}}
        <form method="GET" class="mb-4 d-flex gap-2 flex-wrap">
            <input type="text" name="titre" value="{{ request('titre') }}" class="form-control" placeholder="Titre">
            <input type="text" name="compositeur" value="{{ request('compositeur') }}" class="form-control" placeholder="Compositeur">
            <select name="genre" class="form-select">
                <option value="">-- Genre --</option>
                @foreach(['Classique','Jazz','Pop','Rock','Electronique','Symphonique','Ambient'] as $genre)
                    <option value="{{ $genre }}" {{ request('genre') === $genre ? 'selected' : '' }}>{{ $genre }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Filtrer</button>
        </form>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Liste des partitions --}}
        @if($partitions->count())
            <div class="row g-4">
                @foreach($partitions as $partition)
                    <div class="col-md-6 col-lg-4">
                        <x-partition-card :partition="$partition" />
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $partitions->onEachSide(1)->links() }}
            </div>
        @else
            <div class="alert alert-info text-center"><i class="bi bi-info-circle"></i> Aucune partition disponible</div>
        @endif
    </div>
@endsection
