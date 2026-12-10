@extends('layouts.app')

@section('title', 'Mi pedido · '.config('yeyos.name'))

@section('content')
<div class="container y-section">
    <h1 class="y-section-title">Mi pedido</h1>

    @if ($lines->isEmpty())
        <div class="y-panel text-center mt-3">
            <p class="display-6 mb-2">🛒</p>
            <p>Tu carrito está vacío.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-brand">Ver el menú</a>
        </div>
    @else
        <div class="row g-4 mt-1">
            <div class="col-lg-8">
                <div class="y-panel p-0 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table y-table mb-0">
                            <thead>
                                <tr><th>Producto</th><th class="text-end">Precio</th><th>Cantidad</th><th class="text-end">Total</th><th></th></tr>
                            </thead>
                            <tbody>
                            @foreach ($lines as $line)
                                <tr>
                                    <td>
                                        <strong>{{ $line['product']->name }}</strong>
                                        @if ($line['size_label'])<br><small class="text-muted">Tamaño {{ $line['size_label'] }}</small>@endif
                                    </td>
                                    <td class="text-end">${{ number_format($line['unit_price'], 2) }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update', $line['key']) }}" class="d-flex gap-1">
                                            @csrf @method('PATCH')
                                            <input type="number" name="quantity" min="0" max="20" value="{{ $line['qty'] }}" class="form-control form-control-sm y-qty" aria-label="Cantidad">
                                            <button class="btn btn-ghost btn-sm" type="submit">Actualizar</button>
                                        </form>
                                    </td>
                                    <td class="text-end fw-bold">${{ number_format($line['total'], 2) }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('cart.destroy', $line['key']) }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-link text-danger" type="submit" aria-label="Quitar">✕</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('menu.index') }}" class="btn btn-ghost">← Seguir pidiendo</a>
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-link text-muted" type="submit">Vaciar carrito</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="y-panel">
                    <h2 class="h4">Resumen</h2>
                    <div class="y-line"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
                    <div class="y-line text-muted small"><span>Envío a domicilio</span><span>se calcula al confirmar</span></div>
                    <a href="{{ route('checkout.create') }}" class="btn btn-brand w-100 mt-3">Continuar con el pedido</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
