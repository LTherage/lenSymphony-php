<x-auth-layout>
    <h1 class="text-2xl font-bold mb-4">Mon Profil</h1>
    <form method="POST" action="/profile">
        @csrf
        <input type="text" name="username" value="{{ $user->username }}" placeholder="Nom" class="w-full mb-2 p-2 border rounded">
        <input type="email" name="email" value="{{ $user->email }}" placeholder="Email" class="w-full mb-2 p-2 border rounded">
        <input type="password" name="password" placeholder="Nouveau mot de passe" class="w-full mb-2 p-2 border rounded">
        <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" class="w-full mb-2 p-2 border rounded">
        <button type="submit" class="w-full bg-green-500 text-white p-2 rounded">Mettre à jour</button>
    </form>
</x-auth-layout>
