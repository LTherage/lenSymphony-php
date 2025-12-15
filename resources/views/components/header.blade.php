<header class="container my-3">
    @if (Route::has('login'))
        <nav class="d-flex justify-content-end gap-2">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-outline-light">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @endif
            @endauth
        </nav>
    @endif
</header>
