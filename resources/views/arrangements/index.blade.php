@extends('layouts.app')

@section('title', 'Gérer les arrangements')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold mb-0">
                <i class="bi bi-music-note-list"></i> Gérer les arrangements
            </h1>

            {{--@can('create', App\Models\Arrangement::class)
                <a href="{{ route('arrangements.create') }}" class="btn btn-lg" style="background:#a78bfa; color:white;">
                    <i class="bi bi-plus-circle"></i> Créer un arrangement
                </a>
            @endcan--}}
        </div>


        <div class="list-group shadow-sm">
            @forelse($arrangements as $arrangement)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 fw-semibold">{{ $arrangement->titre }}</h6>
                        <small class="text-muted">
                            Ajouté le {{ optional($arrangement->dateAjout)->format('d/m/Y') }}
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        @can('update', $arrangement)
                            <a href="{{ route('arrangements.edit', $arrangement) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        @endcan

                        @can('delete', $arrangement)
                            <form action="{{ route('arrangements.destroy', $arrangement) }}"
                                  method="POST"
                                  onsubmit="return confirm('Confirmer la suppression ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="list-group-item text-center text-muted py-4">
                    <i class="bi bi-info-circle"></i> Aucun arrangement
                </div>
            @endforelse
        </div>
    </div>
@endsection
