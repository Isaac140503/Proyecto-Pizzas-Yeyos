<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\StripeCheckout;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function show(Order $order, StripeCheckout $stripe)
    {
        $order->load('items');

        return view('orders.show', [
            'order' => $order,
            'stripeEnabled' => $stripe->enabled(),
        ]);
    }

    public function mine()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(10);

        return view('orders.mine', compact('orders'));
    }

    /** Comprobante del pedido en PDF (Laravel DomPDF). */
    public function ticket(Order $order)
    {
        $order->load('items');

        return Pdf::loadView('pdf.ticket', compact('order'))
            ->setPaper('a5')
            ->download('pedido-'.$order->code.'.pdf');
    }
}
