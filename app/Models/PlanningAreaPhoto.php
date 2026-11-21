<?php

namespace App\Models;

use App\Enums\PlanningPhotoSubject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanningAreaPhoto extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'district_id',
        'planning_passage_id',
        'subject',
        'path',
        'original_name',
        'mime',
        'size',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'subject' => PlanningPhotoSubject::class,
            'size' => 'integer',
        ];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function passage(): BelongsTo
    {
        return $this->belongsTo(PlanningPassage::class, 'planning_passage_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function imageUrl(): string
    {
        return route('planning-areas.photos.image', [$this->district_id, $this]);
    }

    public function sizeLabel(): string
    {
        $bytes = max(0, (int) $this->size);

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0).' KB';
        }

        return $bytes.' B';
    }
}
