<?php

namespace App\Enums;

enum RentalGrade: string
{
    case Excellent = 'excellent';
    case Average = 'average';
    case Normal = 'normal';

    public function label(): string
    {
        return __('rentals.grades.'.$this->value);
    }
}
