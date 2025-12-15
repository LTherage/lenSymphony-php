@extends('layouts.app')

@section('title', 'Modifier un utilisateur')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-4">Modifier l'utilisateur</h3>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Pseudo</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required maxlength="50">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe (optionnel)</label>
                            <input type="password" name="password" class="form-control">
                            <small class="form-text text-muted">Laissez vide pour conserver le mot de passe actuel.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rôle</label>
                            <select name="role" class="form-select" required>
                                <option value="utilisateur" {{ old('role', $user->role) === 'utilisateur' ? 'selected' : '' }}>Utilisateur</option>
                                <option value="arrangeur" {{ old('role', $user->role) === 'arrangeur' ? 'selected' : '' }}>Arrangeur</option>
                                <option value="administrateur" {{ old('role', $user->role) === 'administrateur' ? 'selected' : '' }}>Administrateur</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">Mettre à jour</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

