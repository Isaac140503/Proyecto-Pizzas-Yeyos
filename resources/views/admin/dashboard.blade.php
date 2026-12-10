@extends('layouts.app')

@section('title', 'Panel · '.config('yeyos.name'))

@section('content')
<div class="container y-section">
    <h1 class="y-section-title">Resumen</h1>
    <p class="y-section-sub">Así va el día en {{ config('yeyos.name') }}.</p>

    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="y-stat"><div class="text-muted small">Pedidos nuevos</div><div class="num">{{ $stats['nuevos'] }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="y-stat"><div class="text-muted small">En curso</div><div class="num">{{ $stats['en_curso'] }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="y-stat"><div class="text-muted small">Pedidos de hoy</div><div class="num">{{ $stats['pedidos_hoy'] }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="y-stat"><div class="text-muted small">Ventas de hoy</div><div class="num">${{ number_format($stats['ventas_hoy'], 2) }}</div></div></div>
    </div>

    @if ($stats['por_cobrar'] > 0)
        <div class="alert alert-warning mt-3 mb-0">
            Hay <strong>{{ $stats['por_cobrar'] }}</strong> pedido(s) con tarjeta sin pago confirmado. No los prepares hasta que aparezcan como pagados.
            <a href="{{ route('admin.orders.index') }}" class="alert-link">Revisar pedidos</a>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-2">
        <h2 class="h4 mb-0">Últimos pedidos</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Ver todos</a>
    </div>

    <div class="y-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table y-table mb-0">
                <thead><tr><th>Código</th><th>Cliente</th><th>Entrega</th><th>Estado</th><th>Pago</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>
                @forelse ($latest as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong><br><small class="text-muted">{{ $order->created_at->format('d/m H:i') }}</small></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->deliveryTypeLabel() }}</td>
                        <td><span class="y-badge {{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                        <td><span class="y-badge {{ $order->payment_status }}">{{ $order->paymentStatusLabel() }}</span></td>
                        <td class="text-end">${{ number_format($order->total, 2) }}</td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-ghost btn-sm">Abrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Aún no hay pedidos.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('admin.products.create') }}" class="btn btn-brand">+ Nuevo producto</a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Administrar menú ({{ $stats['productos'] }})</a>
        <a href="{{ route('admin.orders.export') }}" class="btn btn-ghost">⬇ Exportar pedidos (Excel)</a>
    </div>
</div>
@endsection
