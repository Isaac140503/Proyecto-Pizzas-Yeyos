<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'code', 'customer_name', 'phone', 'delivery_type', 'address', 'notes',
        'payment_method', 'payment_status', 'status',
        'subtotal', 'delivery_fee', 'total', 'stripe_session_id', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /** Los pedidos se consultan por su codigo, no por su id. */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function isDelivery(): bool
    {
        return $this->delivery_type === 'domicilio';
    }

    public function statusLabel(): string
    {
        return config('yeyos.order_statuses')[$this->status] ?? $this->status;
    }

    public function paymentStatusLabel(): string
    {
        return config('yeyos.payment_statuses')[$this->payment_status] ?? $this->payment_status;
    }

    public function paymentMethodLabel(): string
    {
        return config('yeyos.payment_methods')[$this->payment_method] ?? $this->payment_method;
    }

    public function deliveryTypeLabel(): string
    {
        return config('yeyos.delivery_types')[$this->delivery_type] ?? $this->delivery_type;
    }

    /** Pasos que ve el cliente en el seguimiento del pedido. */
    public function timeline(): array
    {
        return ['nuevo', 'preparando', $this->isDelivery() ? 'en_camino' : 'listo', 'entregado'];
    }

    public function canPayOnline(): bool
    {
        return $this->payment_method === 'tarjeta'
            && $this->payment_status !== 'pagado'
            && $this->status !== 'cancelado';
    }
}
