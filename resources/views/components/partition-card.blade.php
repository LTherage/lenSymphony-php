<div class="card">
    <h3 class="card-title">{{ $partition->titre }}</h3>
    <p>{{ Str::limit($partition->description, 120) }}</p>

    <div class="card-actions">
        <a href="{{ route('partitions.show', $partition) }}" class="btn btn-primary">Voir</a>

        {{-- Afficher le bouton Modifier seulement si l'utilisateur peut modifier --}}
        @can('update', $partition)
            <a href="{{ route('partitions.edit', $partition) }}" class="btn btn-warning">Modifier</a>
        @endcan

        {{-- Formulaire de suppression avec protection CSRF et méthode DELETE --}}
        @can('delete', $partition)
            <form method="POST" action="{{ route('partitions.destroy', $partition) }}" style="display:inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette partition ?')">
                {!! csrf_field() !!}
                {!! method_field('DELETE') !!}
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        @endcan

        {{-- Bouton action (visible aux utilisateurs connectés) --}}
        @auth
            <a href="#" class="btn btn-outline-secondary">Jouer l'arrangement</a>
        @endauth
    </div>
</div>
