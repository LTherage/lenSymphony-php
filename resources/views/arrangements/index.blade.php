@foreach($arrangements as $arrangement)
    <div class="arrangement">
        <h4>{{ $arrangement->titre }}</h4>

        @can('update', $arrangement)
            <a href="{{ route('arrangements.edit', $arrangement) }}" class="btn">Modifier</a>
        @endcan

        @can('delete', $arrangement)
            <form action="{{ route('arrangements.destroy', $arrangement) }}" method="POST" style="display:inline" onsubmit="return confirm('Confirmer la suppression ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        @endcan
    </div>
@endforeach
