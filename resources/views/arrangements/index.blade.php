
{{-- Bouton Ajouter --}}
@can('create', \App\Models\Arrangement::class)
    <a href="{{ route('arrangements.create') }}" class="btn">Ajouter</a>
@endcan

{{-- Pour chaque arrangement --}}
@foreach($arrangements as $arrangement)
    <div class="arrangement">
        <h4>{{ $arrangement->title }}</h4>

        {{-- Modifier --}}
        @can('update', $arrangement)
            <a href="{{ route('arrangements.edit', $arrangement) }}" class="btn">Modifier</a>
        @endcan

        {{-- Supprimer --}}
        @can('delete', $arrangement)
            <form action="{{ route('arrangements.destroy', $arrangement) }}" method="POST" onsubmit="return confirm('Confirmer ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn">Supprimer</button>
            </form>
        @endcan
    </div>
@endforeach
