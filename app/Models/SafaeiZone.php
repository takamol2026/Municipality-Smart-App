<?php

namespace App\Models;

use App\Enums\RecordStatus;
use App\Support\Tariffs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A zone (موقعیت ساحه) of a city district with its two land grades. */
class SafaeiZone extends Model
{
    protected $fillable = [
        'district_number',
        'location',
        'commercial_grade',
        'residential_grade',
        'sort_order',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'district_number' => 'integer',
            'commercial_grade' => 'integer',
            'residential_grade' => 'integer',
            'sort_order' => 'integer',
            'status' => RecordStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Tariffs::flush());
        static::deleted(fn () => Tariffs::flush());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
