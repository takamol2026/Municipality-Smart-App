<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;
use RuntimeException;

class AnnouncementSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = AnnouncementCategory::query()
            ->where('slug', 'like', 'announcement-category-%')
            ->pluck('id', 'slug');

        $announcements = $this->announcements();

        foreach ($announcements as $index => $announcement) {
            $number = $index + 1;
            $categoryId = $categories[$announcement['category']] ?? null;

            if (! $categoryId) {
                throw new RuntimeException('ابتدا AnnouncementCategorySeeder را اجرا کنید.');
            }

            $this->upsert(Announcement::class, ['slug' => "announcement-{$number}"], [
                'announcement_category_id' => $categoryId,
                'title' => $announcement['title'],
                'lang' => Language::Dari,
                'short_description' => $announcement['short_description'],
                'content' => $announcement['content'],
                'publish_date' => $announcement['publish_date'],
                'expire_date' => null,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        Announcement::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'announcement-'.$number,
                range(1, count($announcements))
            ))
            ->delete();
    }

    /**
     * اطلاعیه و خبرهایی که شاروالی هرات روی سایت خود نشر کرده است.
     *
     * @return list<array{category: string, title: string, short_description: string, content: string, publish_date: string}>
     */
    private function announcements(): array
    {
        return [
            [
                'category' => 'announcement-category-1',
                'title' => 'آغاز آسفالت سرک کاریزک تا بازار شیدایی',
                'short_description' => 'لایه نخست لین شمال این سرک در ناحیه پانزدهم آغاز شده است.',
                'content' => 'شاروالی هرات کار آسفالت لایه نخست لین شمال سرک کاریزک تا بازار شیدایی را در ناحیه پانزدهم آغاز کرده است. طول سرک ۲۲۰۰ متر و عرض آن ۸ متر است. این خبر در ۲۶ حمل ۱۴۰۵ نشر شده است.',
                'publish_date' => '2026-04-15',
            ],
            [
                'category' => 'announcement-category-2',
                'title' => 'آفرگشایی سرک دارالایتام در ناحیه هشتم',
                'short_description' => 'اولین آفرگشایی پروژه‌های انکشافی سال ۱۴۰۵ برای سرک دارالایتام برگزار شد.',
                'content' => 'جلسه آفرگشایی پروژه آسفالت و زیرسازی سرک دارالایتام، به طول ۷۸۱ متر و عرض ۱۰.۵ متر همراه با کانال دو طرف، در ناحیه هشتم برگزار شد. این خبر در ۲۶ حمل ۱۴۰۵ نشر شده است.',
                'publish_date' => '2026-04-15',
            ],
            [
                'category' => 'announcement-category-1',
                'title' => 'نصب لوحه‌های آدرس‌دهی نواحی شهر',
                'short_description' => 'حدود ۹۰ درصد لوحه‌های آدرس جاده‌های نواحی پانزده‌گانه نصب شده است.',
                'content' => 'پروژه نصب لوایح آدرس‌دهی جاده‌های نواحی پانزده‌گانه شهر هرات به ارزش بیش از ۳ میلیون افغانی به مراحل پایانی رسیده است. لوحه‌ها در ابتدای سرک‌های عمومی، جاده‌های فرعی و بلوارها نصب می‌شوند. این خبر در ۲۲ حمل ۱۴۰۵ نشر شده است.',
                'publish_date' => '2026-04-11',
            ],
            [
                'category' => 'announcement-category-4',
                'title' => 'اجاره زمین غرب بند پاشدان',
                'short_description' => 'اعلان اجاره حدود ۱۲۰۴.۹ جریب زمین ملکیت شاروالی در غرب بند پاشدان.',
                'content' => 'شاروالی هرات اعلان داوطلبی اجاره‌دهی موازی حدود ۱۲۰۴.۹ جریب زمین واقع غرب بند پاشدان را نشر کرده است. این زمین ملکیت شاروالی هرات است. اطلاعیه در ۱۳ قوس ۱۴۰۴ نشر شده است.',
                'publish_date' => '2025-12-04',
            ],
            [
                'category' => 'announcement-category-2',
                'title' => 'خریداری چهار عراده وسایط سراچه',
                'short_description' => 'داوطلبی خرید چهار عراده وسایط سراچه چشم‌بلبلی در سال مالی ۱۴۰۴.',
                'content' => 'شاروالی هرات اعلان داوطلبی خریداری چهار عراده وسایط سراچه چشم‌بلبلی را برای سال مالی ۱۴۰۴ نشر کرده است. این اطلاعیه در ۲۸ میزان ۱۴۰۴ نشر شده است.',
                'publish_date' => '2025-10-20',
            ],
            [
                'category' => 'announcement-category-3',
                'title' => 'اطلاعیه به مسوولان اماکن تجارتی',
                'short_description' => 'یادآوری درباره استفاده از آب و رعایت حق اولویت در اماکن تجارتی.',
                'content' => 'شاروالی هرات به مسوولان اماکن تجارتی شهر یادآوری کرده است که با تغییرات اقلیمی و افزایش نفوس، استفاده غیرقانونی از آب و رعایت‌نکردن حق اولویت مشکل‌ساز شده است. این اطلاعیه در ۱۸ قوس ۱۴۰۳ نشر شده است.',
                'publish_date' => '2024-12-08',
            ],
            [
                'category' => 'announcement-category-4',
                'title' => 'اجاره دکان جاده جنوبی مسجد جامع',
                'short_description' => 'داوطلبی یک دربند دکان در بلاک ۹، جاده جنوبی مسجد جامع.',
                'content' => 'شاروالی هرات اعلان داوطلبی اجاره یک دربند دکان، طبق دوم، بلاک ۹، شماره ۱۴، جاده جنوبی مسجد جامع شریف را نشر کرده است. این اعلان در ۱۵ حمل ۱۴۰۵ نشر شده است.',
                'publish_date' => '2026-04-04',
            ],
            [
                'category' => 'announcement-category-2',
                'title' => 'داوطلبی چاه و آبیاری پل رنگینه',
                'short_description' => 'حفر یک حلقه چاه و آبیاری بلوار سرک پل رنگینه تا جکان در ناحیه ششم.',
                'content' => 'اعلان داوطلبی پروژه حفر یک حلقه چاه همراه با آبیاری بلوار سرک پل رنگینه الی جکان، مربوط ناحیه ششم، در ۱۵ حمل ۱۴۰۵ نشر شده است.',
                'publish_date' => '2026-04-04',
            ],
            [
                'category' => 'announcement-category-2',
                'title' => 'داوطلبی آسفالت تلاب علیا در ناحیه دوازدهم',
                'short_description' => 'آسفالت ساحه ابوالولید همراه با کانال، سرک باز و پلچک.',
                'content' => 'اعلان داوطلبی پروژه آسفالت تلاب علیا (ابوالولید) با دو طرف کانال، سرک باز و پلچک‌ها، مربوط ناحیه دوازدهم، در ۱۵ حمل ۱۴۰۵ نشر شده است.',
                'publish_date' => '2026-04-04',
            ],
            [
                'category' => 'announcement-category-1',
                'title' => 'آغاز آسفالت تخت صفر تا پوهنتون غیاثیه',
                'short_description' => 'سرک دو کیلومتری با هزینه حدود ۲۳.۷ میلیون افغانی.',
                'content' => 'کار آسفالت سرک تخت صفر الی پوهنتون غیاثیه به طول ۲۰۰۰ متر و عرض ۷ متر، همراه با پلچک، از بودجه انکشافی شاروالی هرات آغاز شده است. هزینه آن حدود ۲۳٬۷۴۸٬۵۰۰ افغانی اعلام شده است. این خبر در ۵ اسد ۱۴۰۴ نشر شده است.',
                'publish_date' => '2025-07-26',
            ],
            [
                'category' => 'announcement-category-1',
                'title' => 'آغاز آسفالت کوچه زین‌العابدین حوض کرباس',
                'short_description' => 'کوچه ۳۴۵ متری در ناحیه هفتم، با کانال دو طرف.',
                'content' => 'آسفالت کوچه زین‌العابدین حوض کرباس به طول ۳۴۵ متر و عرض ۸ متر، همراه با کانال دو طرف، در ناحیه هفتم آغاز شده است. هزینه آن بیش از ۹.۵ میلیون افغانی از بودجه انکشافی شاروالی اعلام شده است. این خبر در ۱۸ سرطان ۱۴۰۴ نشر شده است.',
                'publish_date' => '2025-07-09',
            ],
            [
                'category' => 'announcement-category-1',
                'title' => 'آسفالت سرک خواجه کله تا پایان‌آب',
                'short_description' => 'لین شرق این سرک در نواحی هفتم و چهاردهم زیر کار است.',
                'content' => 'پروژه آسفالت لین شرق سرک خواجه کله الی پایان‌آب به طول ۳۲۰۰ متر و عرض ۱۰.۵ متر از بودجه انکشافی شاروالی هرات تطبیق می‌شود و مربوط نواحی هفتم و چهاردهم است. بازدید شاروال از جریان کار در ۲۱ حمل ۱۴۰۴ گزارش شده است.',
                'publish_date' => '2025-04-10',
            ],
        ];
    }
}
