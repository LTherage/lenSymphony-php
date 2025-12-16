@props(['partition'])

<div class="card h-100 shadow-sm">
    <div class="card-body d-flex flex-column">
        {{-- Titre et badges --}}
        <h5 class="fw-bold mb-2">
            {{ $partition->titre }}
            @if($partition->xml_path)
                <span class="badge bg-success ms-1" title="Partition XML disponible"><i class="bi bi-file-earmark-music"></i></span>
            @endif
            @if($partition->pdf_path)
                <span class="badge bg-danger ms-1" title="Partition PDF disponible"><i class="bi bi-file-earmark-pdf"></i></span>
            @endif
        </h5>

        {{-- Infos --}}
        <p class="mb-1 text-muted"><i class="bi bi-person"></i> {{ $partition->compositeur }}</p>
        <p class="mb-1"><span class="badge bg-info">{{ $partition->genre }}</span></p>
        <p class="small text-muted mb-3"><i class="bi bi-shuffle"></i> {{ $partition->arrangements()->count() }} arrangement(s)</p>

        {{-- Description courte --}}
        @if($partition->description)
            <p class="text-truncate mb-3">{{ Str::limit($partition->description, 80) }}</p>
        @endif

        {{-- Boutons --}}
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
                <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Supprimer cette partition ?');" class="d-inline-block">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card-footer text-muted small text-center">
        Ajoutée le {{ $partition->dateAjout->format('d/m/Y') }}
    </div>
</div>
