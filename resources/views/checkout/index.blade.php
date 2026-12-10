@extends('layouts.app')

@section('title', 'Confirmar pedido · '.config('yeyos.name'))

@section('content')
<div class="container y-section">
    <h1 class="y-section-title">Confirmar pedido</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4 mt-1">
        @csrf

        <div class="col-lg-7">
            <div class="y-panel">
                <h2 class="h4 mb-3">Tus datos</h2>

                <div class="mb-3">
                    <label for="customer_name" class="form-label fw-bold">Nombre</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="form-control @error('customer_name') is-invalid @enderror" required>
                    @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-bold">Teléfono</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <span class="form-label fw-bold d-block">¿Cómo quieres tu pedido?</span>
                    @foreach (config('yeyos.delivery_types') as $key => $label)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery_type" id="delivery-{{ $key }}" value="{{ $key }}" {{ old('delivery_type', 'domicilio') === $key ? 'checked' : '' }}>
                            <label class="form-check-label" for="delivery-{{ $key }}">
                                {{ $label }}@if ($key === 'domicilio') (+${{ number_format($deliveryFee, 2) }})@endif
                            </label>
                        </div>
                    @endforeach
                    @error('delivery_type')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3" id="address-box">
                    <label for="address" class="form-label fw-bold">Dirección de entrega</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Calle, número, colonia y referencias">
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label fw-bold">Notas (opcional)</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Sin cebolla, tocar el timbre...">{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <span class="form-label fw-bold d-block">Forma de pago</span>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="pay-efectivo" value="efectivo" {{ old('payment_method', 'efectivo') === 'efectivo' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pay-efectivo">💵 Efectivo al recibir o al recoger</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="pay-terminal" value="tarjeta_entrega" {{ old('payment_method') === 'tarjeta_entrega' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pay-terminal">💳 Tarjeta con terminal al recibir o al recoger</label>
                    </div>
                    @if ($stripeEnabled)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay-tarjeta" value="tarjeta" {{ old('payment_method') === 'tarjeta' ? 'checked' : '' }}>
                            <label class="form-check-label" for="pay-tarjeta">🔒 Tarjeta en línea (pago seguro con Stripe)</label>
                        </div>
                    @endif
                    @error('payment_method')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="y-panel">
                <h2 class="h4">Tu pedido</h2>
                @foreach ($lines as $line)
                    <div class="y-line">
                        <span>{{ $line['qty'] }} × {{ $line['product']->name }}@if ($line['size_label']) ({{ $line['size_label'] }})@endif</span>
                        <span>${{ number_format($line['total'], 2) }}</span>
                    </div>
                @endforeach
                <div class="y-line mt-2"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
                <div class="y-line"><span>Envío</span><span id="fee-label">${{ number_format($deliveryFee, 2) }}</span></div>
                <div class="y-line total"><span>Total</span><span id="total-label">${{ number_format($subtotal + $deliveryFee, 2) }}</span></div>
                <button type="submit" class="btn btn-brand w-100 mt-3 btn-lg">Hacer pedido</button>
                <a href="{{ route('cart.index') }}" class="btn btn-link w-100 mt-1">Volver al carrito</a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var fee = {{ (float) $deliveryFee }};
        var subtotal = {{ (float) $subtotal }};
        var radios = document.querySelectorAll('input[name="delivery_type"]');
        var addressBox = document.getElementById('address-box');
        var feeLabel = document.getElementById('fee-label');
        var totalLabel = document.getElementById('total-label');

        function refresh() {
            var delivery = document.querySelector('input[name="delivery_type"]:checked').value === 'domicilio';
            var currentFee = delivery ? fee : 0;
            addressBox.style.display = delivery ? '' : 'none';
            feeLabel.textContent = '$' + currentFee.toFixed(2);
            totalLabel.textContent = '$' + (subtotal + currentFee).toFixed(2);
        }

        radios.forEach(function (radio) { radio.addEventListener('change', refresh); });
        refresh();
    })();
</script>
@endpush
