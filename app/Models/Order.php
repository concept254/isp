<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = ['has_quote_items' => 'boolean', 'subtotal' => 'float'];

    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

}
