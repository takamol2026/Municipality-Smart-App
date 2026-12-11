<?php

namespace App\Models;

use App\Support\Tariffs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One tariff value (rate, price, height…) — see config/tariffs.php. */
class TariffSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'float',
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
