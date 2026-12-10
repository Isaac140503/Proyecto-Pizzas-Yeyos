<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use App\Services\StripeCheckout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart, private StripeCheckout $stripe)
    {
    }

    public function create()
    {
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        return view('checkout.index', [
            'lines' => $lines,
            'subtotal' => round((float) $lines->sum('total'), 2),
            'deliveryFee' => (float) config('yeyos.delivery_fee'),
            'stripeEnabled' => $this->stripe->enabled(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        // Efectivo y tarjeta con terminal siempre; tarjeta en linea solo si Stripe esta configurado
        $methods = ['efectivo', 'tarjeta_entrega'];

        if ($this->stripe->enabled()) {
            $methods[] = 'tarjeta';
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'delivery_type' => ['required', Rule::in(array_keys(config('yeyos.delivery_types')))],
            'address' => ['required_if:delivery_type,domicilio', 'nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in($methods)],
        ]);

        $isDelivery = $data['delivery_type'] === 'domicilio';
        $subtotal = round((float) $lines->sum('total'), 2);
        $deliveryFee = $isDelivery ? (float) config('yeyos.delivery_fee') : 0.0;

        $order = DB::transaction(function () use ($data, $lines, $isDelivery, $subtotal, $deliveryFee) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'code' => Order::generateCode(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'delivery_type' => $data['delivery_type'],
                'address' => $isDelivery ? $data['address'] : null,
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pendiente',
                'status' => 'nuevo',
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => round($subtotal + $deliveryFee, 2),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'size' => $line['size'],
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['qty'],
                    'line_total' => $line['total'],
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        if ($data['payment_method'] === 'tarjeta') {
            return $this->redirectToStripe($order);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('status', '¡Pedido recibido! Te avisaremos por teléfono si necesitamos confirmar algo.');
    }

    /** Reintentar el pago en linea de un pedido que quedo pendiente. */
    public function pay(Order $order): RedirectResponse
    {
        abort_unless($order->canPayOnline() && $this->stripe->enabled(), 404);

        return $this->redirectToStripe($order);
    }

    /** Stripe regresa al cliente aqui; se confirma el pago directamente con Stripe. */
    public function stripeReturn(Request $request, Order $order): RedirectResponse
    {
        $sessionId = (string) $request->query('session_id', '');

        if (
            $order->payment_status !== 'pagado'
            && $sessionId !== ''
            && $this->stripe->enabled()
            && $this->stripe->isPaid($order, $sessionId)
        ) {
            $order->update(['payment_status' => 'pagado', 'paid_at' => now()]);

            return redirect()->route('orders.show', $order)->with('status', '¡Pago recibido! Ya estamos preparando tu pedido.');
        }

        if ($order->payment_status === 'pagado') {
            return redirect()->route('orders.show', $order);
        }

        return redirect()->route('orders.show', $order)
            ->with('error', 'No pudimos confirmar tu pago todavía. Si ya pagaste, espera un momento y recarga esta página.');
    }

    private function redirectToStripe(Order $order): RedirectResponse
    {
        try {
            $session = $this->stripe->createSession($order);
            $order->update(['stripe_session_id' => $session['id']]);

            return redirect()->away($session['url']);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('orders.show', $order)
                ->with('error', 'No pudimos iniciar el pago en línea. Inténtalo de nuevo desde aquí o avísanos para pagar en efectivo.');
        }
    }
}
