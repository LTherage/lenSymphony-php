<div class="card">
    <h3 class="card-title">{{ $partition->title }}</h3>
    <p>{{ Str::limit($partition->description, 120) }}</p>

    <div class="card-actions">
        <a href="{{ route('partitions.show', $partition) }}" class="button">Voir</a>

        @auth
            @if(auth()->user()->role === 'administrateur' || (auth()->user()->role === 'arrangeur' && auth()->user()->id === $partition->creator_id))
                <a href="{{ route('partitions.edit', $partition) }}" class="button">Modifier</a>
                <form method="POST" action="{{ route('partitions.destroy', $partition) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button danger">Supprimer</button>
                </form>
            @endif

            @if(auth()->user()->role === 'arrangeur' || auth()->user()->role === 'administrateur' || auth()->user()->role === 'utilisateur')
                <a href="#" class="button">Jouer l'arrangement</a>
            @endif
        @endauth
    </div>
</div>
