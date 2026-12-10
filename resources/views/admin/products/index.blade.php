@extends('layouts.app')

@section('title', 'Productos · Panel')

@section('content')
<div class="container y-section">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="y-section-title mb-0">Productos del menú</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-brand">+ Nuevo producto</a>
    </div>

    <div class="y-cats">
        <a href="{{ route('admin.products.index') }}" class="y-cat {{ ! $category ? 'active' : '' }}">Todo</a>
        @foreach (config('yeyos.categories') as $key => $label)
            <a href="{{ route('admin.products.index', ['categoria' => $key]) }}" class="y-cat {{ $category === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="y-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table y-table mb-0">
                <thead><tr><th></th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Visible</th><th></th></tr></thead>
                <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td style="width:70px">
                            @if ($product->imageUrl())
                                <img class="y-thumb" src="{{ $product->imageUrl() }}" alt="">
                            @else
                                <span class="y-thumb">{{ config('yeyos.category_icons')[$product->category] ?? '🍕' }}</span>
                            @endif
                        </td>
                        <td><strong>{{ $product->name }}</strong>@if ($product->featured) <span class="y-badge nuevo">⭐ Favorita</span>@endif</td>
                        <td>{{ config('yeyos.categories')[$product->category] ?? $product->category }}</td>
                        <td>
                            @if ($product->isSized())
                                @foreach ($product->sizeOptions() as $key => $price)
                                    <small>{{ config('yeyos.sizes')[$key] ?? $key }}: ${{ number_format($price, 0) }}</small>@if (! $loop->last)<br>@endif
                                @endforeach
                            @else
                                ${{ number_format($product->fromPrice(), 2) }}
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.products.toggle', $product->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $product->active ? 'btn-sun' : 'btn-ghost' }}">{{ $product->active ? 'Visible' : 'Oculto' }}</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-ghost btn-sm">Editar</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Aún no hay productos. Crea el primero con “Nuevo producto”.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
