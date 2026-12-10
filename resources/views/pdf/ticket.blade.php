<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Pedido {{ $order->code }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #2b1b12; }
        h1 { font-size: 20px; margin: 0; color: #d62828; }
        .muted { color: #7a6a5d; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; border-bottom: 2px solid #2b1b12; padding: 5px 3px; font-size: 10px; }
        td { padding: 5px 3px; border-bottom: 1px solid #eadbc2; }
        .right { text-align: right; }
        .total td { font-size: 13px; font-weight: bold; border-bottom: none; border-top: 2px solid #2b1b12; }
        .box { margin-top: 12px; padding: 8px; background: #fff7e8; }
    </style>
</head>
<body>
    <h1>{{ config('yeyos.name') }}</h1>
    <p class="muted" style="margin:2px 0 0">{{ config('yeyos.address') }} · Tel. {{ config('yeyos.phone') }}</p>

    <p style="margin:14px 0 2px"><strong>Pedido {{ $order->code }}</strong></p>
    <p class="muted" style="margin:0">{{ $order->created_at->format('d/m/Y H:i') }} · Estado: {{ $order->statusLabel() }}</p>

    <div class="box">
        <strong>Cliente:</strong> {{ $order->customer_name }}<br>
        <strong>Teléfono:</strong> {{ $order->phone }}<br>
        <strong>Entrega:</strong> {{ $order->deliveryTypeLabel() }}<br>
        @if ($order->address)<strong>Dirección:</strong> {{ $order->address }}<br>@endif
        <strong>Pago:</strong> {{ $order->paymentMethodLabel() }} ({{ $order->paymentStatusLabel() }})
        @if ($order->notes)<br><strong>Notas:</strong> {{ $order->notes }}@endif
    </div>

    <table>
        <thead>
            <tr><th>Cant.</th><th>Producto</th><th class="right">Precio</th><th class="right">Importe</th></tr>
        </thead>
        <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->displayName() }}</td>
                <td class="right">${{ number_format($item->unit_price, 2) }}</td>
                <td class="right">${{ number_format($item->line_total, 2) }}</td>
            </tr>
        @endforeach
            <tr><td colspan="3" class="right">Subtotal</td><td class="right">${{ number_format($order->subtotal, 2) }}</td></tr>
            <tr><td colspan="3" class="right">Envío</td><td class="right">${{ number_format($order->delivery_fee, 2) }}</td></tr>
            <tr class="total"><td colspan="3" class="right">Total</td><td class="right">${{ number_format($order->total, 2) }}</td></tr>
        </tbody>
    </table>

    <p class="muted" style="margin-top:16px; text-align:center">¡Gracias por tu pedido!</p>
</body>
</html>
