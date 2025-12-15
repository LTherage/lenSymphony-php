<div class="card h-100 border-0 shadow-sm partition-card">
    {{-- Header --}}
    <div class="card-header bg-transparent border-0 pb-0">
        <h5 class="fw-bold mb-1 text-truncate" title="{{ $partition->titre }}">
            <i class="bi bi-music-note-beamed text-primary"></i>
            {{ $partition->titre }}
        </h5>
    </div>

    {{-- Body --}}
    <div class="card-body pt-2 d-flex flex-column">
        <p class="text-muted small mb-4">
            {{ Str::limit($partition->description, 120) }}
        </p>

        {{-- Actions --}}
        <div class="mt-auto d-flex justify-content-between align-items-center">

            {{-- Action principale --}}
            <a href="{{ route('partitions.show', $partition) }}"
               class="btn btn-sm btn-primary">
                <i class="bi bi-eye"></i> Voir
            </a>

            {{-- Actions secondaires --}}
            <div class="d-flex gap-1">
                @auth
                    <a href="#" class="btn btn-sm btn-outline-secondary"
                       title="Jouer">
                        <i class="bi bi-play-circle"></i>
                    </a>
                @endauth

                @can('update', $partition)
                    <a href="{{ route('partitions.edit', $partition) }}"
                       class="btn btn-sm btn-outline-warning"
                       title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                @endcan

                @can('delete', $partition)
                    <form method="POST"
                          action="{{ route('partitions.destroy', $partition) }}"
                          onsubmit="return confirm('Supprimer cette partition ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-sm btn-outline-danger"
                                title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
