<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\LicenseOnlineServiceType;
use App\Enums\RecordStatus;
use App\Models\LicenseOnlineService;
use App\Models\LicenseOnlineServiceFile;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class LicenseOnlineServiceSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $services = $this->services();
        $ids = [];

        foreach ($services as $index => $service) {
            $number = $index + 1;

            $record = $this->upsert(LicenseOnlineService::class, [
                'name' => $service['name'],
            ], [
                'type' => $service['type'],
                'lang' => Language::Dari,
                'description' => $service['description'],
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);

            $ids[] = $record->id;

            $this->upsert(LicenseOnlineServiceFile::class, [
                'license_online_service_id' => $record->id,
                'file_path' => "license-online-services/files/item-{$number}.pdf",
            ], [
                'file_name' => $service['file_name'],
                'file_type' => 'application/pdf',
                'file_size' => 0,
            ]);
        }

        LicenseOnlineServiceFile::query()
            ->whereNotIn('license_online_service_id', $ids)
            ->delete();

        LicenseOnlineService::query()
            ->whereNotIn('id', $ids)
            ->delete();
    }

    /**
     * جوازها و فورم‌هایی که شاروالی هرات برای شهروندان و کسبه دارد.
     *
     * @return list<array{name: string, type: LicenseOnlineServiceType, description: string, file_name: string}>
     */
    private function services(): array
    {
        return [
            [
                'name' => 'جواز ساختمانی',
                'type' => LicenseOnlineServiceType::LicenseRequest,
                'description' => 'درخواست جواز اعمار و نظارت ساختمان مطابق نقشه و پلان شهر هرات.',
                'file_name' => 'جواز-ساختمانی.pdf',
            ],
            [
                'name' => 'جواز تجارتی',
                'type' => LicenseOnlineServiceType::LicenseRequest,
                'description' => 'صدور و تجدید جواز کسبه و اماکن تجارتی شهر هرات.',
                'file_name' => 'جواز-تجارتی.pdf',
            ],
            [
                'name' => 'نقشه پلان',
                'type' => LicenseOnlineServiceType::LicenseRequest,
                'description' => 'درخواست نقشه و پلان ساختمانی. مالیه نقشه پلان از عواید شاروالی هرات است.',
                'file_name' => 'نقشه-پلان.pdf',
            ],
            [
                'name' => 'جواز نصب تابلو',
                'type' => LicenseOnlineServiceType::LicenseRequest,
                'description' => 'اجازه نصب بل و تابلوی اعلانات در سطح شهر و پرداخت مالیه اعلانات.',
                'file_name' => 'جواز-تابلو.pdf',
            ],
            [
                'name' => 'جواز حفر چاه',
                'type' => LicenseOnlineServiceType::LicenseRequest,
                'description' => 'درخواست حفر چاه در ساحات شهری، از جمله پروژه‌های آبیاری بلوارها.',
                'file_name' => 'جواز-حفر-چاه.pdf',
            ],
            [
                'name' => 'فورم درخواست جواز ساختمانی',
                'type' => LicenseOnlineServiceType::OnlineForm,
                'description' => 'فورم معلومات مالک، آدرس ساحه و مشخصات ساختمان برای جواز ساختمانی.',
                'file_name' => 'فورم-جواز-ساختمانی.pdf',
            ],
            [
                'name' => 'فورم درخواست جواز تجارتی',
                'type' => LicenseOnlineServiceType::OnlineForm,
                'description' => 'فورم ثبت کسبه، آدرس دکان و نوع فعالیت برای جواز تجارتی.',
                'file_name' => 'فورم-جواز-تجارتی.pdf',
            ],
            [
                'name' => 'فورم تمدید جواز',
                'type' => LicenseOnlineServiceType::OnlineForm,
                'description' => 'فورم تمدید جواز ساختمانی یا تجارتی که مهلت آن تمام شده است.',
                'file_name' => 'فورم-تمدید-جواز.pdf',
            ],
            [
                'name' => 'فورم اجاره ملک شاروالی',
                'type' => LicenseOnlineServiceType::OnlineForm,
                'description' => 'فورم اشتراک در داوطلبی اجاره زمین یا دکان ملکیت شاروالی هرات.',
                'file_name' => 'فورم-اجاره-ملک.pdf',
            ],
        ];
    }
}
