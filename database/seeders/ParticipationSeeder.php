<?php

namespace Database\Seeders;

use App\Enums\ParticipationStatus;
use App\Models\District;
use App\Models\Participation;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class ParticipationSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $statuses = ParticipationStatus::cases();
        $districtIds = District::query()->orderBy('id')->pluck('id')->all();
        $topics = [
            'احداث پارک محل',
            'ساختن سرک فرعی',
            'نصب چراغ روشنایی',
            'احداث کانال فاضلاب',
            'ساخت پیاده‌رو',
            'احداث مکتب ابتدایی',
            'ساخت کلینیک محل',
            'احداث میدان ورزشی',
            'جدول‌کشی جاده',
            'احداث پل کوچک',
        ];

        for ($i = 1; $i <= 150; $i++) {
            $topic = $topics[($i - 1) % count($topics)];
            $districtNumber = $districtIds === [] ? $i : (($i - 1) % count($districtIds)) + 1;

            $this->upsert(Participation::class, ['title' => "پیشنهاد {$topic} شماره {$i}"], [
                'description' => "پیشنهاد می‌شود پروژه {$topic} در ناحیه {$districtNumber} شهر هرات اجرا شود تا مشکل رفت‌وآمد و خدمات محل برطرف گردد.",
                'latitude' => number_format(34.30000000 + ($i * 0.0008), 8, '.', ''),
                'longitude' => number_format(62.15000000 + ($i * 0.0009), 8, '.', ''),
                'full_name' => "شهروند {$i}",
                'phone' => '070'.str_pad((string) $i, 7, '0', STR_PAD_LEFT),
                'district_id' => $districtIds === [] ? null : $districtIds[($i - 1) % count($districtIds)],
                'status' => $statuses[($i - 1) % count($statuses)],
            ]);
        }
    }
}
