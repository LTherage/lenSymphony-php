@extends('layouts.app')

@section('title', 'Détail Arrangement')

@section('content')
    <div class="container py-5">

        <h1 class="mb-4">
            Arrangement : {{ $arrangement->titre ?? $arrangement->title }}
        </h1>

        <ul class="mb-4">
            <li><strong>Titre :</strong> {{ $arrangement->titre ?? $arrangement->title }}</li>
            <li><strong>Date :</strong> {{ $arrangement->date ?? $arrangement->created_at }}</li>
            <li><strong>Partition :</strong> {{ $arrangement->partition->titre ?? '-' }}</li>
            <li><strong>Créateur :</strong> {{ $arrangement->utilisateur->username ?? '-' }}</li>
        </ul>

        @if($arrangement->instruments->count())
            <h5>Pistes et instruments</h5>
            <ul class="mb-4">
                @foreach($arrangement->instruments->sortBy('pivot.track_index') as $idx => $instrument)
                    <li>
                        Piste {{ $idx + 1 }} :
                        {{ $instrument->label }} ({{ $instrument->name }})
                    </li>
                @endforeach
            </ul>
        @endif

        @php
            $xmlFile = $arrangement->partition->xml_path ?? null;

            $wavPathPublic = null;
            $wavPathAbsolute = null;

            if ($xmlFile) {
                // xml_path = "partitions/xxx.xml" → wav = "partitions/xxx.wav"
                $wavFile = preg_replace('/\.xml$/i', '.wav', $xmlFile);

                // URL publique via storage:link → /storage/partitions/xxx.wav
                $wavPathPublic = 'storage/' . $wavFile;

                // Chemin physique → storage/app/public/partitions/xxx.wav
                $wavPathAbsolute = storage_path('app/public/' . $wavFile);
            }
        @endphp

        @if ($wavPathAbsolute && file_exists($wavPathAbsolute))
            <div class="mb-4">
                <h5>Lecture audio</h5>
                <audio controls class="w-100">
                    <source src="{{ asset($wavPathPublic) }}" type="audio/wav">
                    Votre navigateur ne supporte pas la lecture audio.
                </audio>
            </div>
        @else
            <div class="alert alert-warning">
                Aucun fichier audio généré pour cet arrangement.
            </div>

            @auth
                <form method="POST"
                      action="{{ route('arrangements.generate.wav', $arrangement) }}">
                    @csrf
                    <button class="btn btn-success">
                        Générer l’audio
                    </button>
                </form>

                <form method="POST" action="{{ route('arrangements.play', $arrangement) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary mt-2">
                        ▶ Play
                    </button>
                </form>
            @endauth
        @endif



        <a href="{{ url()->previous() }}" class="btn btn-secondary mt-4">
            Retour
        </a>

    </div>
@endsection
