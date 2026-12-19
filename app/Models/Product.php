<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = ['specs' => 'array', 'is_featured' => 'boolean', 'is_special' => 'boolean', 'is_active' => 'boolean', 'price' => 'float', 'sale_price' => 'float'];

    public function category(): BelongsTo { return $this->belongsTo(ProductCategory::class, 'product_category_id'); }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function getCurrentPriceAttribute(): ?float
    {
        if ($this->sale_price !== null && $this->price !== null && $this->sale_price < $this->price) {
            return $this->sale_price;
        }

        return $this->price;
    }

    public function getOnSaleAttribute(): bool
    {
        return $this->sale_price !== null && $this->price !== null && $this->sale_price < $this->price;
    }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image, $this->category?->art_kind ?? 'laptop', $this->id);
    }

    public function getInStockAttribute(): bool { return $this->stock_qty > 0; }

    public function related()
    {
        return static::active()->where('product_category_id', $this->product_category_id)->where('id', '!=', $this->id)->limit(4)->get();
    }

}
