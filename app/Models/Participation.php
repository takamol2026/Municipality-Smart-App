<?php

namespace App\Models;

use App\Enums\ParticipationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participation extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'latitude',
        'longitude',
        'full_name',
        'phone',
        'district_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => ParticipationStatus::class,
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
