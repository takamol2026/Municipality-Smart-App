<?php

namespace App\Models;

use App\Enums\RecordStatus;
use App\Support\Tariffs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A trade (صنف) with its yearly licence price in location categories 1, 2, 3. */
class JawazTrade extends Model
{
    protected $fillable = [
        'jawaz_group_id',
        'name',
        'name_en',
        'price_1',
        'price_2',
        'price_3',
        'sort_order',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'price_1' => 'integer',
            'price_2' => 'integer',
            'price_3' => 'integer',
            'sort_order' => 'integer',
            'status' => RecordStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Tariffs::flush());
        static::deleted(fn () => Tariffs::flush());
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(JawazGroup::class, 'jawaz_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
