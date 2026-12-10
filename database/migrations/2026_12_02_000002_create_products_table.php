<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->index();
            // Precio unico (bebidas, entradas...) o precios por tamano (pizzas)
            $table->decimal('price', 8, 2)->nullable();
            $table->decimal('price_chica', 8, 2)->nullable();
            $table->decimal('price_mediana', 8, 2)->nullable();
            $table->decimal('price_grande', 8, 2)->nullable();
            $table->string('image')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
