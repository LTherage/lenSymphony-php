@extends('layouts.app')

@section('title', 'Créer un arrangement')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Créer un arrangement pour : {{ $partition->titre }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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

            <h4 class="mt-4">Instruments</h4>

            <div class="card mb-3">
                <div class="card-body">
                    @for($i = 0; $i < 6; $i++)
                        <div class="row mb-3">
                            <div class="col-md-4 d-flex align-items-center">
                                <label class="form-label mb-0">
                                    Instrument {{ $i + 1 }}
                                    @if($i === 0)
                                        <span class="text-danger">*</span>
                                    @else
                                        <small class="text-muted">(facultatif)</small>
                                    @endif
                                </label>
                            </div>
                            <div class="col-md-8">
                                <select class="form-select @error("instruments.$i") is-invalid @enderror"
                                        name="instruments[{{ $i }}]"
                                        @if($i === 0) required @endif>
                                    <option value="">Choisir un instrument</option>
                                    @foreach($instruments as $instrument)
                                        <option value="{{ $instrument->id }}"
                                            @selected(old("instruments.$i") == $instrument->id)
                                        >
                                            {{ $instrument->label }} ({{ $instrument->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error("instruments.$i")
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endfor

                    <small class="text-muted">
                        L’instrument 1 est obligatoire. Les 5 suivants sont optionnels.
                    </small>
                </div>
            </div>

            {{-- Boutons de validation --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Créer l’arrangement
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection
