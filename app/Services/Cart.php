<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Carrito de compras guardado en la sesion.
 * Solo se guardan ids, talla y cantidad: los precios siempre se leen de la base de datos.
 */
class Cart
{
    private const KEY = 'cart';

    private const MAX_QTY = 20;

    /** @return array<string, array{product_id:int, size:string, qty:int}> */
    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, string $size, int $quantity): void
    {
        $cart = $this->raw();
        $key = $product->id.'-'.$size;
        $current = $cart[$key]['qty'] ?? 0;

        $cart[$key] = [
            'product_id' => $product->id,
            'size' => $size,
            'qty' => min(self::MAX_QTY, $current + $quantity),
        ];

        session([self::KEY => $cart]);
    }

    public function update(string $key, int $quantity): void
    {
        $cart = $this->raw();

        if (! isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = min(self::MAX_QTY, $quantity);
        }

        session([self::KEY => $cart]);
    }

    public function remove(string $key): void
    {
        $this->update($key, 0);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return (int) array_sum(array_column($this->raw(), 'qty'));
    }

    /**
     * Lineas del carrito con el precio vigente. Quita productos que ya no existen o estan inactivos.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function lines(): Collection
    {
        $raw = $this->raw();

        if ($raw === []) {
            return collect();
        }

        $products = Product::active()
            ->whereIn('id', array_values(array_unique(array_column($raw, 'product_id'))))
            ->get()
            ->keyBy('id');

        $lines = collect();

        foreach ($raw as $key => $row) {
            $product = $products->get($row['product_id']);
            $price = $product?->priceFor($row['size']);

            if ($product === null || $price === null) {
                $this->remove($key);

                continue;
            }

            $lines->push([
                'key' => $key,
                'product' => $product,
                'size' => $row['size'] === 'unico' ? null : $row['size'],
                'size_label' => $product->sizeLabel($row['size']),
                'unit_price' => $price,
                'qty' => $row['qty'],
                'total' => round($price * $row['qty'], 2),
            ]);
        }

        return $lines;
    }

    public function subtotal(): float
    {
        return round((float) $this->lines()->sum('total'), 2);
    }
}
