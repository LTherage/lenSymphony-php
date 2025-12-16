@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="fw-bold mb-4"><i class="bi bi-person-circle"></i> Mon Profil</h1>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Profile Card -->
                <div class="card mb-4">
                    <div class="card-body p-5">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-3 text-center mb-4 mb-md-0">
                                @if($user->avatar)
                                    <img src="{{ $user->avatar }}" alt="Avatar"
                                         class="img-fluid rounded-circle border-4 border-primary"
                                         style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div
                                        class="rounded-circle border border-4 border-dark d-flex align-items-center justify-content-center"
                                        style="width: 150px; height: 150px; background-color: #000000;">
                                    <span class="fw-bold" style="font-size: 3rem; color: white;">
                                        {{ strtoupper(substr($user->username, 0, 1)) }}
                                    </span>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <h2 class="fw-bold mb-2">{{ $user->username }}</h2>
                                <p class="text-muted mb-3"><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                                <div class="mb-3">
                                    @if($user->role === 'administrateur')
                                        <span class="badge bg-danger"><i
                                                class="bi bi-shield-lock"></i> Administrateur</span>
                                    @elseif($user->role === 'arrangeur')
                                        <span class="badge bg-info"><i
                                                class="bi bi-music-note-beamed"></i> Arrangeur</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="bi bi-person"></i> Utilisateur</span>
                                    @endif
                                </div>
                                <p class="text-muted small"><i class="bi bi-calendar"></i> Inscrit
                                    depuis {{ $user->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Profile Form -->
                <div class="card mb-4">
                    <div class="card-header bg-light border-bottom-2">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square"></i> Modifier mes informations</h5>
                    </div>
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="username" class="form-label">Nom d'utilisateur</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                       id="username" name="username" value="{{ old('username', $user->username) }}"
                                       required maxlength="50">
                                @error('username')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label">Adresse email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                       name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
                                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label for="avatar" class="form-label">Avatar (URL)</label>
                                <input type="url" class="form-control @error('avatar') is-invalid @enderror"
                                       id="avatar" name="avatar"
                                       value="{{ old('avatar', $user->avatar) }}"
                                       placeholder="https://example.com/mon-avatar.png">
                                @error('avatar')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>
                            <hr>
                            <h5 class="fw-bold mb-4"><i class="bi bi-key"></i> Modifier le mot de passe (optionnel)</h5>
                            <div class="mb-4">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password">
                                <small class="form-text text-muted d-block mt-2">Laissez vide pour ne pas modifier. Min
                                    8 caractères, 1 majuscule, 1 minuscule, 1 chiffre</small>
                                @error('password')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                       name="password_confirmation">
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i>
                                Enregistrer les modifications
                            </button>
                        </form>
                    </div>
                </div>

                @if($user->isArrangeur())
                    <!-- Arrangeur Section -->
                    <div class="card card-info">
                        <div class="card-header bg-info bg-opacity-10 border-bottom-2">
                            <h5 class="mb-0 fw-bold text-info"><i class="bi bi-music-note-beamed"></i> Espace Arrangeur
                            </h5>
                        </div>
                        <div class="card-body p-5">
                            <p class="text-muted mb-4">En tant qu'arrangeur, vous avez accès à des fonctionnalités
                                spéciales pour créer et gérer vos arrangements.</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold"><i class="bi bi-file-earmark-plus"></i> Créer
                                                un arrangement</h6>
                                            <p class="card-text text-muted small">Créez de nouveaux arrangements pour
                                                vos partitions préférées.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold"><i class="bi bi-list-check"></i> Mes
                                                arrangements</h6>
                                            <p class="card-text text-muted small">Gérez et consultez tous vos
                                                arrangements publiés.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($user->isAdmin())
                    <!-- Admin Section -->
                    <div class="card card-warning mt-4">
                        <div class="card-header bg-warning bg-opacity-10 border-bottom-2">
                            <h5 class="mb-0 fw-bold text-warning"><i class="bi bi-shield-lock"></i> Panneau
                                d'Administration</h5>
                        </div>
                        <div class="card-body p-5">
                            <p class="text-muted mb-4">Gérez les utilisateurs, les partitions et les arrangements de la
                                plateforme.</p>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-warning">
                                <i class="bi bi-people-fill"></i> Gérer les utilisateurs
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-8 mx-auto">
            {{-- Section Partitions --}}
            <div class="mb-5 p-3 bg-light rounded shadow-sm">
                <h4 class="mb-3 text-primary border-bottom pb-2 text-center">Partitions créées</h4>
                @if($partitions->isEmpty())
                    <p class="text-muted text-center">Aucune partition créée.</p>
                @else
                    <div class="row g-3 justify-content-center">
                        @foreach($partitions as $partition)
                            @include('partitions.partition-card', ['partition' => $partition])
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Section Arrangements --}}
            <div class="mb-5 p-3 bg-light rounded shadow-sm">
                <h4 class="mb-3 text-success border-bottom pb-2 text-center">Arrangements créés</h4>
                @if($arrangements->isEmpty())
                    <p class="text-muted text-center">Aucun arrangement créé.</p>
                @else
                    <div class="row g-3 justify-content-center">
                        @foreach($arrangements as $arrangement)
                            @include('components.card-arrangement', ['arrangement' => $arrangement])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection
