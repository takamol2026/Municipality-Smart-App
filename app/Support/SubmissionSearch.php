<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

/**
 * Search box of the complaints, suggestions and participation lists, made to
 * stay fast with millions of records:
 *
 *  - a number (record no. or phone, Persian or Latin digits) uses indexes:
 *    the id, or phone numbers that start with it (0799… also finds +93799…);
 *  - text searches title, description, name and phone as before. On very
 *    large tables combine it with the status filter to keep it quick.
 *
 * LIKE wildcards typed by the user (% and _) are searched literally.
 */
class SubmissionSearch
{
    public static function apply(Builder $query, string $raw): void
    {
        $term = trim(strtr($raw, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]));

        if ($term === '') {
            return;
        }

        $digits = preg_replace('/[\s\-()#]/', '', $term) ?? '';

        if (preg_match('/^\+?\d{1,15}$/', $digits) === 1) {
            $query->where(function (Builder $query) use ($digits) {
                $plain = ltrim($digits, '+');
                if (strlen($plain) <= 10) {
                    $query->orWhere('id', (int) $plain);
                }
                $query->orWhere('phone', 'like', self::escape($digits).'%');
                if (str_starts_with($plain, '0') && strlen($plain) > 1) {
                    $query->orWhere('phone', 'like', '+93'.self::escape(substr($plain, 1)).'%');
                }
            });

            return;
        }

        $like = '%'.self::escape($term).'%';
        $query->where(function (Builder $query) use ($like) {
            $query->where('title', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhere('full_name', 'like', $like)
                ->orWhere('phone', 'like', $like);
        });
    }

    private static function escape(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
