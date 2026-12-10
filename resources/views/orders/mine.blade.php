@extends('layouts.app')

@section('title', 'Mis pedidos · '.config('yeyos.name'))

@section('content')
<div class="container y-section">
    <h1 class="y-section-title">Mis pedidos</h1>

    @if ($orders->isEmpty())
        <div class="y-panel text-center mt-3">
            <p class="display-6 mb-2">🍕</p>
            <p>Todavía no tienes pedidos.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-brand">Ver el menú</a>
        </div>
    @else
        <div class="y-panel p-0 overflow-hidden mt-3">
            <div class="table-responsive">
                <table class="table y-table mb-0">
                    <thead><tr><th>Código</th><th>Fecha</th><th>Estado</th><th>Pago</th><th class="text-end">Total</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->code }}</strong></td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="y-badge {{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                            <td><span class="y-badge {{ $order->payment_status }}">{{ $order->paymentStatusLabel() }}</span></td>
                            <td class="text-end">${{ number_format($order->total, 2) }}</td>
                            <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="btn btn-ghost btn-sm">Ver</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
