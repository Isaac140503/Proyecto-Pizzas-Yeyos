<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('yeyos.name'))</title>
    <meta name="description" content="@yield('description', config('yeyos.tagline'))">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🍕%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=lilita-one:400|nunito:400,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/yeyos.css') }}">
    @stack('head')
</head>
<body>
@inject('cartService', 'App\Services\Cart')

<div class="y-topbar">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>🕐 {{ config('yeyos.hours') }}</span>
        <span>📞 <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('yeyos.phone')) }}">{{ config('yeyos.phone') }}</a></span>
    </div>
</div>

<nav class="navbar navbar-expand-md y-nav sticky-top">
    <div class="container">
        <a class="y-brand navbar-brand" href="{{ route('inicio') }}">🍕 {{ config('yeyos.name') }}</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-md-3">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menú</a></li>
            </ul>

            <ul class="navbar-nav align-items-md-center gap-md-1">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Crear cuenta</a></li>
                @else
                    @if (auth()->user()->is_admin)
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Panel</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.mine') ? 'active' : '' }}" href="{{ route('orders.mine') }}">Mis pedidos</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Salir ({{ auth()->user()->name }})</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </li>
                @endguest
                <li class="nav-item ms-md-2">
                    <a class="y-cart-btn" href="{{ route('cart.index') }}">
                        🛒 Mi pedido
                        @if ($cartService->count() > 0)
                            <span class="y-cart-count">{{ $cartService->count() }}</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@if (request()->is('admin*'))
    @include('partials.admin-nav')
@endif

<main>
    @if (session('status') || session('error'))
        <div class="container mt-3">
            @if (session('status'))
                <div class="alert alert-success mb-0" role="alert">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-0 {{ session('status') ? 'mt-2' : '' }}" role="alert">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    @yield('content')
</main>

<footer class="y-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5>🍕 {{ config('yeyos.name') }}</h5>
                <p class="mb-0">{{ config('yeyos.tagline') }}</p>
            </div>
            <div class="col-md-4">
                <h5>Contacto</h5>
                <p class="mb-1">📍 {{ config('yeyos.address') }}</p>
                <p class="mb-0">📞 <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('yeyos.phone')) }}">{{ config('yeyos.phone') }}</a></p>
            </div>
            <div class="col-md-4">
                <h5>Horario</h5>
                <p class="mb-0">{{ config('yeyos.hours') }}</p>
            </div>
        </div>
        <div class="copy">© {{ date('Y') }} {{ config('yeyos.name') }}. Todos los derechos reservados.</div>
    </div>
</footer>

@if (config('yeyos.whatsapp'))
    <a class="y-whatsapp" href="https://wa.me/{{ preg_replace('/\D/', '', config('yeyos.whatsapp')) }}" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">💬</a>
@endif

@stack('scripts')
</body>
</html>
