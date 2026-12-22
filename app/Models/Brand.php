<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $guarded = [];

    protected $casts = ['is_own' => 'boolean', 'is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderByDesc('is_own')->orderBy('sort');
    }

    public function products()
    {
        return Product::active()->where('brand', $this->name);
    }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image, 'chip', $this->id ?? 1);
    }

    public function getLogoUrlAttribute(): string
    {
        return Media::url($this->logo, 'chip', $this->id ?? 1);
    }
}
