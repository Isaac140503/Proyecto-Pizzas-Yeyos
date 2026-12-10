<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    public function __construct(private ?string $status = null)
    {
    }

    public function headings(): array
    {
        return [
            'Código', 'Fecha', 'Cliente', 'Teléfono', 'Entrega', 'Dirección', 'Pago',
            'Estado de pago', 'Estado', 'Productos', 'Subtotal', 'Envío', 'Total',
        ];
    }

    public function collection(): Collection
    {
        return Order::with('items')
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->latest()
            ->get()
            ->map(fn (Order $order) => [
                $order->code,
                $order->created_at->format('Y-m-d H:i'),
                $order->customer_name,
                $order->phone,
                $order->deliveryTypeLabel(),
                $order->address,
                $order->paymentMethodLabel(),
                $order->paymentStatusLabel(),
                $order->statusLabel(),
                $order->items->map(fn ($item) => $item->quantity.' x '.$item->displayName())->implode(', '),
                (float) $order->subtotal,
                (float) $order->delivery_fee,
                (float) $order->total,
            ]);
    }
}
