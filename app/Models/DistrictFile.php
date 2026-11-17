<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DistrictFile extends Model
{
    use SoftDeletes;

    protected $table = 'districts_files';

    protected $fillable = [
        'location',
        'district_id',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function isImage(): bool
    {
        return in_array(strtolower(pathinfo((string) $this->location, PATHINFO_EXTENSION)), [
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg',
        ], true);
    }
}
