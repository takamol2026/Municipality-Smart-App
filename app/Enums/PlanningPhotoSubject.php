<?php

namespace App\Enums;

enum PlanningPhotoSubject: string
{
    case District = 'district';
    case Passage = 'passage';

    public function label(): string
    {
        return match ($this) {
            self::District => __('planning.subject_district'),
            self::Passage => __('planning.subject_passage'),
        };
    }
}
