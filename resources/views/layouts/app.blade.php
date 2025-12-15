<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Site')</title>
    <!-- Bootstrap Personal Theme CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cosmo/bootstrap.min.css" rel="stylesheet">



</head>
<body>

<!-- Navbar -->
@include('components.navbar')

<!-- Header -->
@include('components.header')

<!-- Main content -->
<main class="container py-5">
    @yield('content')
</main>

<!-- Footer -->
@include('components.footer')

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
