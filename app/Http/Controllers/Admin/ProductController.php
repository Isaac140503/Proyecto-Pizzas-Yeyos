<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('categoria');
        $category = array_key_exists((string) $category, config('yeyos.categories')) ? $category : null;

        $products = Product::query()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('admin.products.index', compact('products', 'category'));
    }

    public function create()
    {
        return view('admin.products.create', ['product' => new Product(['active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Producto creado.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $newImage = $this->storeImage($request->file('image'));
            $this->deleteImage($product->image);
            $data['image'] = $newImage;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'Producto actualizado.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['active' => ! $product->active]);

        return back()->with('status', $product->active ? 'Producto visible en el menú.' : 'Producto oculto del menú.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Producto eliminado.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', Rule::in(array_keys(config('yeyos.categories')))],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'price_chica' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'price_mediana' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'price_grande' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $hasPrice = collect(['price', 'price_chica', 'price_mediana', 'price_grande'])
            ->contains(fn ($field) => filled($data[$field] ?? null));

        if (! $hasPrice) {
            throw ValidationException::withMessages([
                'price' => 'Captura un precio único o al menos un precio por tamaño.',
            ]);
        }

        unset($data['image']);
        $data['active'] = $request->boolean('active');
        $data['featured'] = $request->boolean('featured');

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'producto';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function storeImage(UploadedFile $file): string
    {
        $directory = public_path('images/products');
        File::ensureDirectoryExists($directory);

        $name = time().'-'.Str::random(6).'.'.$file->extension();

        // Se usa copy() en lugar de move(): en Windows (sobre todo dentro de OneDrive) Symfony
        // puede decir que la carpeta no es escribible aunque si lo sea.
        if (! @copy($file->getRealPath(), $directory.DIRECTORY_SEPARATOR.$name)) {
            throw ValidationException::withMessages([
                'image' => 'No se pudo guardar la foto. Revisa los permisos de la carpeta public/images/products.',
            ]);
        }

        return $name;
    }

    private function deleteImage(?string $image): void
    {
        if ($image) {
            File::delete(public_path('images/products/'.$image));
        }
    }
}