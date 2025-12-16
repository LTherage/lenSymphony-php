@extends('layouts.app')

@section('title', 'Créer un arrangement')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Créer un arrangement pour : {{ $partition->titre }}</h1>

        <form method="POST" action="{{ route('arrangements.store') }}">
            @csrf

            <input type="hidden" name="partition_id" value="{{ $partition->id }}">

            <div class="mb-3">
                <label for="titre" class="form-label">Titre de l'arrangement</label>
                <input type="text" class="form-control" id="titre" name="titre"
                       value="{{ old('titre') }}" required maxlength="50">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description (optionnelle)</label>
                <textarea class="form-control" id="description" name="description"
                          maxlength="500">{{ old('description') }}</textarea>
            </div>

            <h4 class="mt-4">Pistes et instruments</h4>

            @foreach($tracks as $index => $track)
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Piste {{ $index + 1 }}
                        </label>
                        <input type="text"
                               class="form-control"
                               name="tracks[{{ $index }}][name]"
                               value="{{ old("tracks.$index.name", $track) }}"
                               readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Instrument</label>
                        <select class="form-select"
                                name="tracks[{{ $index }}][instrument_id]"
                                required>
                            <option value="" disabled selected>Choisir un instrument</option>
                            @foreach($instruments as $instrument)
                                <option value="{{ $instrument->id }}"
                                    @selected(old("tracks.$index.instrument_id") == $instrument->id)
                                >
                                    {{ $instrument->label }} ({{ $instrument->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary">Créer</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
