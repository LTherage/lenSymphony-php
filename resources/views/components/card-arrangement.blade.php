@props(['arrangement'])

<div class="card h-100 shadow-sm">
    <div class="card-body d-flex flex-column">
        {{-- Titre et partition --}}
        <h5 class="fw-bold mb-2">{{ $arrangement->titre }}</h5>
        <p class="mb-1 text-muted">
            Partition : {{ $arrangement->partition->titre ?? 'N/A' }}
        </p>

        {{-- Description courte --}}
        @if($arrangement->description)
            <p class="text-truncate mb-3">{{ Str::limit($arrangement->description, 80) }}</p>
        @endif

        {{-- Boutons --}}
        <div class="mt-auto d-flex gap-2 flex-wrap">
            <a href="{{ route('arrangements.show', $arrangement) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye"></i> Voir
            </a>

            @can('update', $arrangement)
                <a href="{{ route('arrangements.edit', $arrangement) }}" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Modifier
                </a>
            @endcan

            @can('delete', $arrangement)
                <form action="{{ route('arrangements.destroy', $arrangement) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Voulez-vous vraiment supprimer cet arrangement ?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            @endcan

            <button class="btn btn-success btn-sm mt-2" onclick="alert('Lecture en cours de développement')">
                <i class="bi bi-play-fill"></i> Jouer
            </button>
        </div>
    </div>

    <div class="card-footer text-muted small text-center">
        Ajouté le {{ optional($arrangement->dateAjout)->format('d/m/Y') }}
    </div>
</div>
