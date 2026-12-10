@extends('layouts.app')

@section('title', 'Pedido '.$order->code.' · '.config('yeyos.name'))

@section('content')
@php
    $steps = $order->timeline();
    $current = array_search($order->status, $steps, true);
    $current = $current === false ? 1 : $current;
@endphp
<div class="container y-section">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h1 class="y-section-title mb-1">Pedido {{ $order->code }}</h1>
            <span class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="y-badge {{ $order->status }}">{{ $order->statusLabel() }}</span>
            <span class="y-badge {{ $order->payment_status }}">Pago: {{ $order->paymentStatusLabel() }}</span>
        </div>
    </div>

    <div class="y-panel mb-4">
        @if ($order->status === 'cancelado')
            <p class="mb-0 text-danger fw-bold">Este pedido fue cancelado. Si tienes dudas, llámanos al {{ config('yeyos.phone') }}.</p>
        @else
            <ol class="y-timeline">
                @foreach ($steps as $i => $step)
                    <li class="{{ $i <= $current ? 'done' : '' }} {{ $i === $current ? 'current' : '' }}">
                        <span class="dot">{{ $i + 1 }}</span>
                        <span>{{ config('yeyos.order_statuses')[$step] }}</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    @if ($order->canPayOnline() && $stripeEnabled)
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Tu pago con tarjeta está pendiente.</span>
            <form method="POST" action="{{ route('checkout.pay', $order) }}">
                @csrf
                <button type="submit" class="btn btn-brand btn-sm">💳 Pagar ahora</button>
            </form>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="y-panel">
                <h2 class="h4">Detalle</h2>
                @foreach ($order->items as $item)
                    <div class="y-line">
                        <span>{{ $item->quantity }} × {{ $item->displayName() }}</span>
                        <span>${{ number_format($item->line_total, 2) }}</span>
                    </div>
                @endforeach
                <div class="y-line mt-2"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                <div class="y-line"><span>Envío</span><span>${{ number_format($order->delivery_fee, 2) }}</span></div>
                <div class="y-line total"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="y-panel">
                <h2 class="h4">Datos del pedido</h2>
                <p class="mb-1"><strong>Cliente:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Teléfono:</strong> {{ $order->phone }}</p>
                <p class="mb-1"><strong>Entrega:</strong> {{ $order->deliveryTypeLabel() }}</p>
                @if ($order->address)<p class="mb-1"><strong>Dirección:</strong> {{ $order->address }}</p>@endif
                <p class="mb-1"><strong>Pago:</strong> {{ $order->paymentMethodLabel() }}</p>
                @if ($order->notes)<p class="mb-1"><strong>Notas:</strong> {{ $order->notes }}</p>@endif
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('orders.ticket', $order) }}" class="btn btn-ghost btn-sm">⬇ Descargar comprobante (PDF)</a>
                    <a href="{{ route('menu.index') }}" class="btn btn-sun btn-sm">Pedir algo más</a>
                </div>
            </div>
        </div>
    </div>

    <p class="text-muted small mt-3">Guarda esta página o tu código <strong>{{ $order->code }}</strong> para ver el estado de tu pedido.</p>
</div>
@endsection
