<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class NewsPost extends Model
{
    protected $guarded = [];

    protected $casts = ['is_featured' => 'boolean', 'is_published' => 'boolean', 'published_at' => 'datetime'];

    public function category(): BelongsTo { return $this->belongsTo(NewsCategory::class, 'news_category_id'); }

    public function scopePublished($q) { return $q->where('is_published', true)->where('published_at', '<=', now()); }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image, $this->icon ?: 'chip', $this->id);
    }

    public function getTagListAttribute(): array
    {
        return array_filter(array_map('trim', explode(',', (string) $this->tags)));
    }

}
