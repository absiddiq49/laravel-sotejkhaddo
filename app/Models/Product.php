<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'price',
        'original_price',
        'weight',
        'category',
        'image',
        'description',
        'in_stock',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'integer',
        'original_price' => 'integer',
        'in_stock' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'homemade' => 'হোমমেড',
            'mango' => 'ফ্রেশ আম',
            default => 'গুড়',
        };
    }
}
