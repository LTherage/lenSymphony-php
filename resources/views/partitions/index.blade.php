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


    @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($partitions->count())
            <div class="row g-4">
                @foreach($partitions as $partition)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold mb-2">
                                    {{ $partition->titre }}
                                    @if($partition->xml_path)<span class="badge bg-success ms-1" title="Partition XML disponible"><i class="bi bi-file-earmark-music"></i></span>@endif
                                    @if($partition->pdf_path)<span class="badge bg-danger ms-1" title="Partition PDF disponible"><i class="bi bi-file-earmark-pdf"></i></span>@endif
                                </h5>

                                <p class="mb-1 text-muted"><i class="bi bi-person"></i> {{ $partition->compositeur }}</p>
                                <p class="mb-1"><span class="badge bg-info">{{ $partition->genre }}</span></p>
                                <p class="small text-muted mb-3"><i class="bi bi-shuffle"></i> {{ $partition->arrangements()->count() }} arrangement(s)</p>

                                <div class="mt-auto d-flex gap-2 flex-wrap">
                                    <a href="{{ route('partitions.show', $partition) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> Voir</a>

                                    @if($partition->xml_path)
                                        <a href="{{ asset('storage/' . $partition->xml_path) }}" target="_blank" class="btn btn-outline-success btn-sm" title="Télécharger le XML"><i class="bi bi-download"></i></a>
                                    @endif
                                    @if($partition->pdf_path)
                                        <a href="{{ asset('storage/' . $partition->pdf_path) }}" target="_blank" class="btn btn-outline-danger btn-sm" title="Télécharger le PDF"><i class="bi bi-download"></i></a>
                                    @endif

                                    @can('update', $partition)
                                        <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                                    @endcan
                                    @can('delete', $partition)
                                        <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Supprimer cette partition ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                            <div class="card-footer text-muted small text-center">Ajoutée le {{ $partition->dateAjout->format('d/m/Y') }}</div>
                        </div>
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
