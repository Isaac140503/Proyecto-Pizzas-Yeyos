@extends('layouts.app')

@section('title', 'Pedidos · Panel')

@section('content')
<div class="container y-section">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="y-section-title mb-0">Pedidos</h1>
        <a href="{{ route('admin.orders.export', array_filter(['status' => $status])) }}" class="btn btn-ghost">⬇ Exportar a Excel</a>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por código, nombre o teléfono">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select" aria-label="Filtrar por estado">
                <option value="">Todos los estados</option>
                @foreach (config('yeyos.order_statuses') as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-brand flex-grow-1" type="submit">Filtrar</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost">Limpiar</a>
        </div>
    </form>

    <div class="y-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table y-table mb-0">
                <thead><tr><th>Código</th><th>Cliente</th><th>Entrega</th><th>Pago</th><th>Estado</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong><br><small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                        <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->phone }}</small></td>
                        <td>{{ $order->deliveryTypeLabel() }}</td>
                        <td>{{ $order->paymentMethodLabel() }}<br><span class="y-badge {{ $order->payment_status }}">{{ $order->paymentStatusLabel() }}</span></td>
                        <td><span class="y-badge {{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                        <td class="text-end">${{ number_format($order->total, 2) }}</td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-ghost btn-sm">Abrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No hay pedidos con esos filtros.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
