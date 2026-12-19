<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class GalleryItem extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image, $this->icon ?: 'chip', $this->id);
    }

}
