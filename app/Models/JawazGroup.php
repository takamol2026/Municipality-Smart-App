<?php

namespace App\Models;

use App\Enums\RecordStatus;
use App\Support\Tariffs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A group (گروپ) of the trade-licence tariff. */
class JawazGroup extends Model
{
    protected $fillable = [
        'number',
        'name',
        'name_en',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'status' => RecordStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Tariffs::flush());
        static::deleted(fn () => Tariffs::flush());
    }

    public function trades(): HasMany
    {
        return $this->hasMany(JawazTrade::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
