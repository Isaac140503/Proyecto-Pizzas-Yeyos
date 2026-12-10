<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function __construct(private Cart $cart)
    {
    }

    public function index()
    {
        return view('cart.index', [
            'lines' => $this->cart->lines(),
            'subtotal' => $this->cart->subtotal(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->active, 404);

        $options = $product->sizeOptions();
        abort_if($options === [], 404);

        $data = $request->validate([
            'size' => ['nullable', 'string', Rule::in(array_keys($options))],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $size = $data['size'] ?? ($product->isSized() ? null : 'unico');

        if ($size === null) {
            return back()->withErrors(['size' => 'Elige un tamaño.'])->withInput();
        }

        $this->cart->add($product, $size, (int) $data['quantity']);

        return redirect()
            ->route('cart.index')
            ->with('status', "Agregamos {$product->name} a tu pedido.");
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $this->cart->update($key, (int) $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function destroy(string $key): RedirectResponse
    {
        $this->cart->remove($key);

        return redirect()->route('cart.index');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('status', 'Vaciamos tu carrito.');
    }
}
