<x-auth-layout>
    <h1 class="text-2xl font-bold mb-4">Mon Profil</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf

        <div class="mb-2">
            <label>Nom</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full p-2 border rounded">
            @error('username') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full p-2 border rounded">
            @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-2">
            <label>Nouveau mot de passe</label>
            <input type="password" name="password" class="w-full p-2 border rounded">
            @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-2">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="w-full p-2 border rounded">
        </div>

        <button type="submit" class="w-full bg-green-500 text-white p-2 rounded">Mettre à jour</button>
    </form>
</x-auth-layout>
