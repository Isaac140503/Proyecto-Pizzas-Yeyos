<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Pago con tarjeta mediante Stripe Checkout (pagina de pago alojada por Stripe).
 * Usa la API REST directamente, sin paquetes adicionales.
 */
class StripeCheckout
{
    private const API = 'https://api.stripe.com/v1/checkout/sessions';

    public function enabled(): bool
    {
        return filled(config('yeyos.stripe_secret'));
    }

    /**
     * Crea la sesion de pago y devuelve su id y la URL a la que se envia al cliente.
     *
     * @return array{id: string, url: string}
     */
    public function createSession(Order $order): array
    {
        $order->loadMissing('items');

        $lineItems = [];

        foreach ($order->items as $item) {
            $lineItems[] = [
                'quantity' => $item->quantity,
                'price_data' => [
                    'currency' => config('yeyos.currency'),
                    'unit_amount' => (int) round((float) $item->unit_price * 100),
                    'product_data' => ['name' => $item->displayName()],
                ],
            ];
        }

        if ((float) $order->delivery_fee > 0) {
            $lineItems[] = [
                'quantity' => 1,
                'price_data' => [
                    'currency' => config('yeyos.currency'),
                    'unit_amount' => (int) round((float) $order->delivery_fee * 100),
                    'product_data' => ['name' => 'Envío a domicilio'],
                ],
            ];
        }

        $response = Http::asForm()
            ->withToken(config('yeyos.stripe_secret'))
            ->post(self::API, [
                'mode' => 'payment',
                'success_url' => route('checkout.return', $order).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('orders.show', $order),
                'client_reference_id' => $order->code,
                'metadata' => ['order_code' => $order->code],
                'line_items' => $lineItems,
            ]);

        if ($response->failed() || ! $response->json('url')) {
            throw new RuntimeException('Stripe: '.($response->json('error.message') ?? 'HTTP '.$response->status()));
        }

        return ['id' => $response->json('id'), 'url' => $response->json('url')];
    }

    /** Consulta a Stripe (no confia en lo que diga el navegador) si la sesion se pago por el monto correcto. */
    public function isPaid(Order $order, string $sessionId): bool
    {
        $response = Http::withToken(config('yeyos.stripe_secret'))
            ->get(self::API.'/'.rawurlencode($sessionId));

        if ($response->failed()) {
            return false;
        }

        return $response->json('payment_status') === 'paid'
            && $response->json('client_reference_id') === $order->code
            && (int) $response->json('amount_total') === (int) round((float) $order->total * 100);
    }
}
