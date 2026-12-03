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
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                               href="{{ route('admin.orders.index') }}">Orders</a>
                        </li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex gap-2">
                {{-- Rute login/register dibuat modul 5.1.1; sebelum ada, tautan diarahkan ke "#". --}}
                <a class="btn btn-outline-light btn-sm px-3"
                   href="{{ Route::has('login') ? route('login') : '#' }}">Login</a>
                <a class="btn btn-light btn-sm px-3"
                   href="{{ Route::has('register') ? route('register') : '#' }}">Register</a>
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
