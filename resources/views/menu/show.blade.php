@extends('layouts.app')

@section('title', $product->name.' · '.config('yeyos.name'))
@section('description', \Illuminate\Support\Str::limit($product->description, 150))

@section('content')
@php
    $options = $product->sizeOptions();
    $defaultSize = old('size', array_key_exists('mediana', $options) ? 'mediana' : array_key_first($options));
@endphp
<div class="container y-section">
    <a href="{{ route('menu.index', ['categoria' => $product->category]) }}" class="text-decoration-none">← Volver al menú</a>

    <div class="row g-4 mt-1">
        <div class="col-md-6">
            <div class="y-detail-media">
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                @else
                    <span class="y-card-emoji" aria-hidden="true">{{ config('yeyos.category_icons')[$product->category] ?? '🍕' }}</span>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <span class="y-pill">{{ config('yeyos.categories')[$product->category] ?? $product->category }}</span>
            <h1 class="mt-2">{{ $product->name }}</h1>
            <p class="lead">{{ $product->description }}</p>

            <form method="POST" action="{{ route('cart.store', $product) }}" class="y-panel">
                @csrf

                @if ($product->isSized())
                    <label class="fw-bold mb-2">Elige el tamaño</label>
                    <div class="y-sizes">
                        @foreach ($options as $key => $price)
                            <input type="radio" class="btn-check" name="size" id="size-{{ $key }}" value="{{ $key }}" {{ $defaultSize === $key ? 'checked' : '' }} required>
                            <label class="y-size" for="size-{{ $key }}">
                                <strong>{{ config('yeyos.sizes')[$key] ?? $key }}</strong>
                                <span>${{ number_format($price, 2) }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('size')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                @else
                    <p class="y-price fs-3 mb-3">${{ number_format($product->fromPrice(), 2) }}</p>
                @endif

                <div class="d-flex flex-wrap align-items-end gap-3">
                    <div>
                        <label for="quantity" class="fw-bold d-block mb-1">Cantidad</label>
                        <input type="number" id="quantity" name="quantity" min="1" max="20" value="{{ old('quantity', 1) }}" class="form-control y-qty" required>
                    </div>
                    <button type="submit" class="btn btn-brand btn-lg">Agregar al pedido</button>
                </div>
                @error('quantity')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            </form>
        </div>
    </div>
</div>
@endsection
