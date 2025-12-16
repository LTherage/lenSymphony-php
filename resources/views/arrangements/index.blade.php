@extends('layouts.app')

@section('title', 'Gérer les arrangements')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold mb-0">
                <i class="bi bi-music-note-list"></i> Gérer les arrangements
            </h1>
        </div>

        @if($arrangements->count())
            <div class="row g-4">
                @foreach($arrangements as $arrangement)
                    <div class="col-md-6 col-lg-4">
                        <x-card-arrangement :arrangement="$arrangement" />
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $arrangements->onEachSide(1)->links() }}
            </div>
        @else
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucun arrangement
            </div>
        @endif
    </div>
@endsection
