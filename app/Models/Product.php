<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CONDITIONS = ['new' => 'New', 'used' => 'Used', 'demo' => 'Demo', 'refurbished' => 'Refurbished'];

    public const STOCK = ['in_stock' => 'In stock', 'on_order' => 'Available on order', 'out_of_stock' => 'Out of stock'];

    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'brand', 'short_description', 'description', 'specs', 'price', 'condition', 'stock_status', 'image', 'gallery', 'is_featured', 'is_active'];

    protected $casts = ['gallery' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'stock_qty' => 'integer'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getPriceLabelAttribute(): string
    {
        return money($this->price);
    }

    public function getStockLabelAttribute(): string
    {
        return self::STOCK[$this->stock_status] ?? 'Ask us';
    }

    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->condition] ?? 'New';
    }

    /** Specs are stored one per line as "Label: value" so they stay easy to edit. */
    public function getSpecListAttribute(): array
    {
        $out = [];
        foreach (preg_split('/\R/', (string) $this->specs) as $line) {
            if (str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $out[trim($key)] = trim($value);
            }
        }

        return $out;
    }
}
