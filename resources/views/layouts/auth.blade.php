<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Authentification')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
    <main class="w-full max-w-md p-6 bg-white shadow rounded">
        @yield('content')
        <p class="mt-4 text-sm text-gray-500 text-center">Fonctionnalités commentaires et likes/dislikes : implémentées ultérieurement.</p>
    </main>
</body>
</html>
