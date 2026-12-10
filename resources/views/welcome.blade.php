@extends('layouts.app')

@section('title', config('yeyos.name').' · Pizzería')

@section('content')
<section class="y-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="y-pill">🔥 Horneada al momento</span>
                <h1 class="y-hero-title">Pizza hecha al momento, <span>directo a tu mesa.</span></h1>
                <p class="lead mb-4">{{ config('yeyos.tagline') }} Pide en línea y recógela o te la enviamos a casa.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('menu.index') }}" class="btn btn-brand btn-lg">Ver el menú</a>
                    <a href="{{ route('menu.index', ['categoria' => 'pizzas']) }}" class="btn btn-ghost btn-lg">Pedir una pizza</a>
                </div>
                <ul class="y-perks">
                    <li>🛵 Entrega a domicilio</li>
                    <li>💳 Paga en Transferencia o en efectivo</li>
                </ul>
            </div>
                       <div class="col-lg-6 text-center">
                <div class="y-pizza-wrap">
                    <svg class="y-pizza-svg" viewBox="0 0 220 220" role="img" aria-label="Pizza de pepperoni">
                        <circle cx="110" cy="110" r="106" fill="#E3A03A"/>
                        <circle cx="110" cy="110" r="96" fill="#F6B945"/>
                        <circle cx="110" cy="110" r="88" fill="#D62828" opacity=".85"/>
                        <circle cx="110" cy="110" r="84" fill="#FFD166"/>
                        <g fill="#C1121F">
                            <circle cx="78" cy="70" r="14"/><circle cx="140" cy="64" r="14"/>
                            <circle cx="168" cy="112" r="13"/><circle cx="132" cy="150" r="14"/>
                            <circle cx="80" cy="146" r="14"/><circle cx="52" cy="108" r="13"/>
                            <circle cx="110" cy="108" r="15"/>
                        </g>
                        <g fill="#8F0D16" opacity=".55">
                            <circle cx="74" cy="66" r="3"/><circle cx="144" cy="60" r="3"/><circle cx="170" cy="116" r="3"/>
                            <circle cx="128" cy="154" r="3"/><circle cx="84" cy="150" r="3"/><circle cx="48" cy="104" r="3"/><circle cx="106" cy="104" r="3"/>
                        </g>
                        <g fill="#2E7D32">
                            <ellipse cx="100" cy="76" rx="9" ry="5" transform="rotate(-30 100 76)"/>
                            <ellipse cx="158" cy="86" rx="9" ry="5" transform="rotate(35 158 86)"/>
                            <ellipse cx="150" cy="132" rx="9" ry="5" transform="rotate(-20 150 132)"/>
                            <ellipse cx="104" cy="138" rx="9" ry="5" transform="rotate(40 104 138)"/>
                            <ellipse cx="66" cy="124" rx="9" ry="5" transform="rotate(-35 66 124)"/>
                        </g>
                        <g stroke="#B9791E" stroke-width="1.5" opacity=".45">
                            <line x1="110" y1="22" x2="110" y2="198"/>
                            <line x1="22" y1="110" x2="198" y2="110"/>
                            <line x1="48" y1="48" x2="172" y2="172"/>
                            <line x1="172" y1="48" x2="48" y2="172"/>
                        </g>
                    </svg>
                    <img src="{{ asset('images/logo.png') }}" alt="Logo de {{ config('yeyos.name') }}" class="y-pizza-logo">
                </div>
            </div>
</section>

@if ($featured->isNotEmpty())
<section class="y-section">
    <div class="container">
        <h2 class="y-section-title">Las favoritas de la casa</h2>
        <p class="y-section-sub">Las que más piden nuestros clientes.</p>
        <div class="row g-4">
            @foreach ($featured as $product)
                <div class="col-sm-6 col-lg-3">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('menu.index') }}" class="btn btn-ghost">Ver todo el menú</a>
        </div>
    </div>
</section>
@endif

<section class="y-section pt-0">
    <div class="container">
        <h2 class="y-section-title text-center">Pedir es muy fácil</h2>
        <p class="y-section-sub text-center">En tres pasos tienes tu pizza en camino.</p>
        <div class="row g-4 y-steps">
            <div class="col-md-4"><div class="y-step"><div class="y-step-num">1</div><h3 class="h5">Elige</h3><p class="mb-0 text-muted">Explora el menú y agrega lo que se te antoje.</p></div></div>
            <div class="col-md-4"><div class="y-step"><div class="y-step-num">2</div><h3 class="h5">Confirma y paga</h3><p class="mb-0 text-muted">Con tarjeta en línea o en efectivo al recibir.</p></div></div>
            <div class="col-md-4"><div class="y-step"><div class="y-step-num">3</div><h3 class="h5">Disfruta</h3><p class="mb-0 text-muted">Sigue tu pedido en tiempo real hasta tu puerta.</p></div></div>
        </div>
    </div>
</section>

<section class="y-section pt-0">
    <div class="container">
        <div class="y-cta">
            <h2>¿Antojo de pizza?</h2>
            <p class="mb-3">{{ config('yeyos.hours') }} · {{ config('yeyos.address') }}</p>
            <a href="{{ route('menu.index') }}" class="btn btn-sun btn-lg">Pedir ahora</a>
        </div>
    </div>
</section>
@endsection
