<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use Searchable;

    protected $fillable = [
        'name', 'slug', 'description', 'category',
        'price', 'price_chica', 'price_mediana', 'price_grande',
        'image', 'active', 'featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_chica' => 'decimal:2',
            'price_mediana' => 'decimal:2',
            'price_grande' => 'decimal:2',
            'active' => 'boolean',
            'featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * Opciones de precio: talla => precio. Los productos de precio unico usan la clave "unico".
     *
     * @return array<string, float>
     */
    public function sizeOptions(): array
    {
        $options = [];

        foreach (array_keys(config('yeyos.sizes')) as $key) {
            $value = $this->{'price_'.$key};

            if ($value !== null) {
                $options[$key] = (float) $value;
            }
        }

        if ($options === [] && $this->price !== null) {
            $options['unico'] = (float) $this->price;
        }

        return $options;
    }

    public function isSized(): bool
    {
        foreach (array_keys(config('yeyos.sizes')) as $key) {
            if ($this->{'price_'.$key} !== null) {
                return true;
            }
        }

        return false;
    }

    public function sizeLabel(?string $size): ?string
    {
        return $size === null ? null : (config('yeyos.sizes')[$size] ?? null);
    }

    public function priceFor(?string $size): ?float
    {
        return $this->sizeOptions()[$size ?? 'unico'] ?? null;
    }

    public function fromPrice(): float
    {
        $options = $this->sizeOptions();

        return $options === [] ? 0.0 : min($options);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('images/products/'.$this->image) : null;
    }

    /**
     * Campos sobre los que busca Laravel Scout.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return (bool) $this->active;
    }
}
