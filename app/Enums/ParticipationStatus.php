<?php

namespace App\Enums;

enum ParticipationStatus: string
{
    case Pending = 'pending';
    case Reviewing = 'reviewing';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('participations.status_pending'),
            self::Reviewing => __('participations.status_reviewing'),
            self::Resolved => __('participations.status_resolved'),
            self::Rejected => __('participations.status_rejected'),
        };
    }
}
