<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sissy Cookies')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/sissy.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    @php
        $cartCount = array_sum(session('cart', []));
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
    @endphp

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-md sc-navbar">
        <div class="container">

            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('home') }}">
                Sissy Cookies
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-controls="mainNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="mainNav">

                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home', 'products.*') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    @auth
                        @if (! $isAdmin && Route::has('orders.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                                   href="{{ route('orders.index') }}">
                                    My Orders
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Right Navigation: Cart & Authentication -->
                <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">

                    {{-- Cart Link (Guest & Customer — UI-03 s.d. UI-06) --}}
                    @if (! $isAdmin && Route::has('cart.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cart.*') ? 'active fw-semibold' : '' }}"
                               href="{{ route('cart.index') }}">
                                Cart
                                @if ($cartCount > 0)
                                    <span class="badge rounded-pill bg-light text-dark ms-1">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="btn btn-outline-light btn-sm px-3"
                                   href="{{ route('login') }}">
                                    Login
                                </a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="btn btn-light btn-sm px-3"
                                   href="{{ route('register') }}">
                                    Register
                                </a>
                            </li>
                        @endif
                    @else
                        {{-- Admin Navigation --}}
                        @if ($isAdmin)
                            @if (Route::has('admin.dashboard'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                       href="{{ route('admin.dashboard') }}">
                                        Admin Dashboard
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('admin.orders.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                       href="{{ route('admin.orders.index') }}">
                                        Orders
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('admin.schedules.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}"
                                       href="{{ route('admin.schedules.index') }}">
                                        Production Schedule
                                    </a>
                                </li>
                            @endif
                        @endif

                        {{-- User Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle"
                               href="#"
                               id="navbarDropdown"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="navbarDropdown">
                                @if (! $isAdmin && Route::has('orders.index'))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('orders.index') }}">
                                            My Orders
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="sc-footer text-center py-3 small">
        &copy; {{ date('Y') }} Sissy Cookies
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>