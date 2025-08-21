<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Nazila Motor') }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom Sidebar CSS -->
    <link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
</head>
<body>
<div id="app" class="d-flex">

    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column p-3">
        <h4 class="text-white mb-4">{{ config('app.name', 'Nazila Motor') }}</h4>

        <div class="menu-title">MAIN MENU</div>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="/" class="nav-link text-white">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="/customers" class="nav-link text-white">
                    <i class="bi bi-person-circle me-2"></i> Customer
                </a>
            </li>
            <li>
                <a href="/categories" class="nav-link text-white">
                    <i class="bi bi-box-seam me-2"></i> Category
                </a>
            </li>
            <li>
                <a href="/products" class="nav-link text-white">
                    <i class="bi bi-receipt me-2"></i> Product
                </a>
            </li>
            <li>
                <a href="/purchases" class="nav-link text-white">
                    <i class="bi bi-receipt me-2"></i> Purchase
                </a>
            </li>
            <li>
                <a href="/purchasedetail" class="nav-link text-white">
                    <i class="bi bi-receipt me-2"></i> Purchase Detail
                </a>
            </li>
            <li>
                <a href="/sales" class="nav-link text-white">
                    <i class="bi bi-receipt me-2"></i> Sale Belum Selesai!!
                </a>
            </li>
            <li>
                <a href="/stocklogs" class="nav-link text-white">
                    <i class="bi bi-journal me-2"></i> Stock
                </a>
            </li>
            <li>
                <a href="/users" class="nav-link text-white">
                    <i class="bi bi-journal me-2"></i> User
                </a>
            </li>
            <li>
                <a href="/transactions" class="nav-link text-white">
                    <i class="bi bi-cash-coin me-2"></i> Transaction
                </a>
            </li>


        </ul>

        <hr class="text-secondary">

        <!-- Auth Menu -->
        @guest
            @if (Route::has('login'))
                <a class="nav-link text-white" href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-in-right me-2"></i> {{ __('Login') }}
                </a>
            @endif

            @if (Route::has('register'))
                <a class="nav-link text-white" href="{{ route('register') }}">
                    <i class="bi bi-person-plus me-2"></i> {{ __('Register') }}
                </a>
            @endif
        @else
            <div class="dropdown mt-auto">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                   id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <strong>{{ Auth::user()->name }}</strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark shadow" aria-labelledby="dropdownUser1">
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        @endguest
    </nav>

    <!-- Main Content -->
    <div class="content flex-grow-1">
        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>

@stack('scripts')
</body>
</html>
