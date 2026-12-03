<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sissy Cookies')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/sissy.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md sc-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Sissy Cookies</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home', 'products.*') ? 'active' : '' }}"
                       href="{{ route('home') }}">Home</a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                @guest
                    <a class="btn btn-outline-light btn-sm px-3" href="{{ route('login') }}">Log In</a>
                    <a class="btn btn-light btn-sm px-3" href="{{ route('register') }}">Sign Up</a>
                @else
                    <span class="navbar-text text-white me-2">{{ Auth::user()->name }}</span>
                    @if (Auth::user()->isAdmin())
                        <a class="btn btn-outline-light btn-sm px-3" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm px-3">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @yield('content')
</main>

<footer class="sc-footer text-center py-3 small">
    &copy; {{ date('Y') }} Sissy Cookies
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
