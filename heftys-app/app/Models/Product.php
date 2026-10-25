<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['category_id', 'name', 'slug', 'description', 'price', 'image', 'is_available', 'is_featured', 'is_new'])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Product::available()->get() : uniquement les produits commandables
    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_available', true);
    }

    /**
     * Les images du seeder sont dans public/images,
     * celles envoyées depuis l'admin sont dans storage/app/public/products.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) {
                return asset('images/placeholder.svg');
            }

            if (str_starts_with($this->image, 'products/')) {
                return Storage::url($this->image);
            }

            return asset('images/'.$this->image);
        });
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => format_price($this->price));
    }
}
