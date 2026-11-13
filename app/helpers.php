<?php

use App\Models\Announcement;

if (! function_exists('jalali_date')) {
    function jalali_date(mixed $value, string $format = 'Y/m/d'): ?string
    {
        return Announcement::toJalaliDate($value, $format);
    }
}
