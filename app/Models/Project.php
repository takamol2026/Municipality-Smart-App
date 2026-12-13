<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\RecordStatus;
use App\Traits\ConvertsJalaliDates;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use ConvertsJalaliDates;
    protected $fillable = [
        'project_category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'status',
        'location',
        'project_type',
        'bidding_method',
        'contractor_name',
        'contract_price',
        'contract_duration',
        'benefits',
        'start_date',
        'end_date',
        'image',
        'status_publish',
        'sort_order',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => RecordStatus::class,
            'status_publish' => PublishStatus::class,
            'contract_price' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProjectMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    protected function jalaliDateAttributes(): array
    {
        return [
            'start_date',
            'end_date',
        ];
    }
}
