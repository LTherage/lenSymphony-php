@extends('layouts.app')

@section('title', 'Modifier Arrangement')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Modifier l'arrangement</h1>

        <form method="POST" action="{{ route('arrangements.update', $arrangement) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre"
                       value="{{ old('titre', $arrangement->titre) }}" required maxlength="50">
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date"
                       value="{{ old('date', optional($arrangement->created_at)->format('Y-m-d')) }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description"
                          maxlength="500">{{ old('description', $arrangement->description) }}</textarea>
            </div>

            <h4 class="mt-4">Pistes et instruments</h4>

            @foreach($tracks as $index => $track)
                @php
                    $currentInstrument = $currentInstruments[$index] ?? null;
                @endphp
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Piste {{ $index + 1 }}
                        </label>
                        <input type="text"
                               class="form-control"
                               name="tracks[{{ $index }}][name]"
                               value="{{ old("tracks.$index.name", $track['name'] ?? $track) }}"
                               readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Instrument</label>
                        <select class="form-select"
                                name="tracks[{{ $index }}][instrument_id]"
                                required>
                            @foreach($instruments as $instrument)
                                <option value="{{ $instrument->id }}"
                                    @selected(
                                        old("tracks.$index.instrument_id", optional($currentInstrument)->id)
                                        == $instrument->id
                                    )
                                >
                                    {{ $instrument->label }} ({{ $instrument->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
