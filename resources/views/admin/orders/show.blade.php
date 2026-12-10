@extends('layouts.app')

@section('title', 'Pedido '.$order->code.' · Panel')

@section('content')
<div class="container y-section">
    <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">← Volver a pedidos</a>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mt-2 mb-3">
        <div>
            <h1 class="y-section-title mb-1">Pedido {{ $order->code }}</h1>
            <span class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="y-badge {{ $order->status }}">{{ $order->statusLabel() }}</span>
            <span class="y-badge {{ $order->payment_status }}">Pago: {{ $order->paymentStatusLabel() }}</span>
        </div>
    </div>

    @if ($order->payment_method === 'tarjeta' && $order->payment_status !== 'pagado' && $order->status !== 'cancelado')
        <div class="alert alert-warning">Pago con tarjeta <strong>sin confirmar</strong>. No lo prepares hasta que aparezca como pagado.</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="y-panel mb-4">
                <h2 class="h4">Productos</h2>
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

            <div class="y-panel">
                <h2 class="h4">Cliente y entrega</h2>
                <p class="mb-1"><strong>Nombre:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Teléfono:</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $order->phone) }}">{{ $order->phone }}</a></p>
                <p class="mb-1"><strong>Entrega:</strong> {{ $order->deliveryTypeLabel() }}</p>
                @if ($order->address)<p class="mb-1"><strong>Dirección:</strong> {{ $order->address }}</p>@endif
                <p class="mb-1"><strong>Forma de pago:</strong> {{ $order->paymentMethodLabel() }}</p>
                @if ($order->paid_at)<p class="mb-1"><strong>Pagado:</strong> {{ $order->paid_at->format('d/m/Y H:i') }}</p>@endif
                @if ($order->notes)<p class="mb-0"><strong>Notas:</strong> {{ $order->notes }}</p>@endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="y-panel">
                <h2 class="h4">Actualizar pedido</h2>
                <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
                    @csrf @method('PATCH')

                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Estado</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach (config('yeyos.order_statuses') as $key => $label)
                                <option value="{{ $key }}" {{ old('status', $order->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="payment_status" class="form-label fw-bold">Estado del pago</label>
                        <select id="payment_status" name="payment_status" class="form-select @error('payment_status') is-invalid @enderror">
                            @foreach (config('yeyos.payment_statuses') as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_status', $order->payment_status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('payment_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-brand w-100">Guardar cambios</button>
                </form>

                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('orders.ticket', $order) }}" class="btn btn-ghost btn-sm">⬇ Comprobante PDF</a>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener">Vista del cliente</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
