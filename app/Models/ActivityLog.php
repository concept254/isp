<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Media;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    protected $guarded = [];

    public static function record(string $action, ?string $description = null): void
    {
        try {
            static::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'description' => $description ? Str::limit($description, 480) : null,
                'ip' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
        }
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

}
