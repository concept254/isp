<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $guarded = [];

    protected $casts = ['features' => 'array', 'process' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image, 'shield', $this->id);
    }

    public function related()
    {
        return static::active()->where('id', '!=', $this->id)->limit(3)->get();
    }

}
