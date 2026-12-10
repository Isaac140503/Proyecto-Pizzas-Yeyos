<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function home()
    {
        $featured = Product::active()->where('featured', true)->orderBy('name')->take(4)->get();

        if ($featured->isEmpty()) {
            $featured = Product::active()->where('category', 'pizzas')->orderBy('name')->take(4)->get();
        }

        return view('welcome', compact('featured'));
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'string', Rule::in(array_keys(config('yeyos.categories')))],
        ]);

        $q = trim($validated['q'] ?? '');
        $category = $validated['categoria'] ?? null;

        if ($q !== '') {
            // Busqueda con Laravel Scout
            $products = Product::search($q)->query(fn ($builder) => $builder->active())->get();

            if ($category) {
                $products = $products->where('category', $category);
            }
        } else {
            $products = Product::active()
                ->when($category, fn ($builder) => $builder->where('category', $category))
                ->get();
        }

        $grouped = $products->sortBy('name')->groupBy('category');

        return view('menu.index', compact('grouped', 'q', 'category'));
    }

    public function show(Product $product)
    {
        abort_unless($product->active, 404);

        return view('menu.show', compact('product'));
    }
}
