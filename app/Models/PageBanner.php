<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class PageBanner extends Model
{
    protected $guarded = [];

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image, 'chip', $this->id ?? 1);
    }
}
