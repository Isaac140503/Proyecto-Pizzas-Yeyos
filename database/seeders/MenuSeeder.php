<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Menu de ejemplo. Los precios son ilustrativos: editalos desde el panel de administracion.
     * Se puede ejecutar varias veces sin duplicar productos.
     */
    public function run(): void
    {
        $pizzas = [
            ['Pepperoni', 'Salsa de tomate, Queso y Pepperoni.', 109, 149, 189, true],
            ['Hawaiana', 'Jamón y piña.', 109, 149, 189, true],
            ['Mexicana', 'Chorizo, jalapeño, cebolla morada y Salchicha de Azar y Tocino.', 119, 159, 199, true],
            ['Carnes frías', 'Pepperoni, Jamón y Salchicha.', 129, 169, 219, true],
            ['New York', 'Pimientos, Requeson, Cebolla, Pepperoni, Pollo y Acietunas.', 99, 139, 179, false],
            ['Cañon', 'Jamón, Jalapeño, Pepperoni y Requeson.', 125, 165, 209, false],
            ['Vegetariana', 'Champiñones, Pimientos, Cebolla, Aceitunas.', 109, 149, 189, false],
        ];

        foreach ($pizzas as [$name, $description, $small, $medium, $large, $featured]) {
            $this->upsert($name, 'pizzas', $description, [
                'price_chica' => $small,
                'price_mediana' => $medium,
                'price_grande' => $large,
            ], $featured);
        }

        $others = [
            ['Palitos de ajo', 'entradas', 'Seis palitos de masa con mantequilla de ajo y queso.', 59],
            ['Alitas BBQ', 'entradas', 'Ocho alitas bañadas en salsa BBQ con aderezo.', 119],
            ['Papas gajo', 'entradas', 'Papas sazonadas con especias, crujientes por fuera.', 69],
            ['Refresco 600 ml', 'bebidas', 'Elige tu sabor favorito.', 25],
            ['Refresco 2 L', 'bebidas', 'Ideal para compartir.', 45],
            ['Limonada', 'bebidas', 'Preparada al momento, 500 ml.', 35],
            ['Rollos de canela', 'postres', 'Cuatro rollos tibios con glaseado.', 59],
            ['Brownie de chocolate', 'postres', 'Brownie casero con nuez.', 45],
        ];

        foreach ($others as [$name, $category, $description, $price]) {
            $this->upsert($name, $category, $description, ['price' => $price], false);
        }
    }

    /** @param  array<string, int|float>  $prices */
    private function upsert(string $name, string $category, string $description, array $prices, bool $featured): void
    {
        Product::updateOrCreate(
            ['slug' => Str::slug($name)],
            array_merge([
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'active' => true,
                'featured' => $featured,
            ], $prices),
        );
    }
}
