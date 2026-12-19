<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class Branch extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean', 'is_hq' => 'boolean'];
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }

    public function getMapUrlAttribute(): string
    {
        return 'https://www.google.com/maps?q='.urlencode($this->map_query ?: trim($this->address.' '.$this->city.' '.$this->country)).'&output=embed';
    }

}
