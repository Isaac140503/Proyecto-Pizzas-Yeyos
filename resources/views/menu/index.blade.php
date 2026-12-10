@extends('layouts.app')

@section('title', 'Menú · '.config('yeyos.name'))

@section('content')
<div class="container y-section">
    <h1 class="y-section-title">Nuestro menú</h1>
    <p class="y-section-sub">Elige tus favoritos y arma tu pedido.</p>

    <form method="GET" action="{{ route('menu.index') }}" class="y-search">
        @if ($category)
            <input type="hidden" name="categoria" value="{{ $category }}">
        @endif
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar pizza, bebida o postre..." aria-label="Buscar en el menú">
        <button type="submit" class="btn btn-brand">Buscar</button>
    </form>
    @error('q')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

    <div class="y-cats">
        <a href="{{ route('menu.index', array_filter(['q' => $q])) }}" class="y-cat {{ ! $category ? 'active' : '' }}">Todo</a>
        @foreach (config('yeyos.categories') as $key => $label)
            <a href="{{ route('menu.index', array_filter(['categoria' => $key, 'q' => $q])) }}" class="y-cat {{ $category === $key ? 'active' : '' }}">
                {{ config('yeyos.category_icons')[$key] ?? '' }} {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($q !== '')
        <p class="text-muted">Resultados para <strong>“{{ $q }}”</strong>
            · <a href="{{ route('menu.index', array_filter(['categoria' => $category])) }}">Quitar búsqueda</a></p>
    @endif

    @php($shown = 0)
    @foreach (config('yeyos.categories') as $key => $label)
        @php($items = $grouped->get($key))
        @continue(blank($items))
        @php($shown += $items->count())

        <h2 class="mt-4 mb-3">{{ config('yeyos.category_icons')[$key] ?? '' }} {{ $label }}</h2>
        <div class="row g-4">
            @foreach ($items as $product)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    @endforeach

    @if ($shown === 0)
        <div class="y-panel text-center">
            <p class="display-6 mb-2">🍕</p>
            <p class="mb-0">No encontramos productos{{ $q !== '' ? ' con esa búsqueda' : ' en esta categoría' }}.</p>
        </div>
    @endif
</div>
@endsection
