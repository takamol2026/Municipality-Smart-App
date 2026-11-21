<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Enums\RecordStatus;
use App\Models\Project;
use App\Models\ProjectCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProjectSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = ProjectCategory::query()
            ->where('slug', 'like', 'project-category-%')
            ->pluck('id', 'slug');

        $projects = $this->projects();

        foreach ($projects as $index => $project) {
            $number = $index + 1;
            $categoryId = $categories[$project['category']] ?? null;

            if (! $categoryId) {
                throw new RuntimeException('ابتدا ProjectCategorySeeder را اجرا کنید.');
            }

            $this->upsert(Project::class, ['slug' => "project-{$number}"], [
                'project_category_id' => $categoryId,
                'title' => $project['title'],
                'short_description' => $project['short_description'],
                'description' => $project['description'],
                'status' => RecordStatus::Active,
                'location' => $project['location'],
                'benefits' => $project['benefits'],
                'start_date' => $project['start_date'],
                'end_date' => null,
                'status_publish' => $project['status_publish'],
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        Project::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'project-'.$number,
                range(1, count($projects))
            ))
            ->delete();
    }

    /**
     * پروژه‌هایی که شاروالی هرات اعلان یا آغاز کرده است.
     *
     * @return list<array{category: string, title: string, short_description: string, description: string, location: string, benefits: string, start_date: ?string, status_publish: PublishStatus}>
     */
    private function projects(): array
    {
        return [
            [
                'category' => 'project-category-1',
                'title' => 'آسفالت سرک کاریزک تا بازار شیدایی',
                'short_description' => 'لایه نخست لین شمال، به طول ۲۲۰۰ متر در ناحیه پانزدهم.',
                'description' => 'آسفالت لایه نخست لین شمال سرک کاریزک تا بازار شیدایی به طول ۲۲۰۰ متر و عرض ۸ متر. کار در حمل ۱۴۰۵ آغاز شده است.',
                'location' => 'ناحیه پانزدهم، سرک کاریزک تا بازار شیدایی',
                'benefits' => 'بهتر شدن رفت‌وآمد در شمال شهر و اتصال کاریزک به بازار شیدایی.',
                'start_date' => '2026-04-15',
                'status_publish' => PublishStatus::InProgress,
            ],
            [
                'category' => 'project-category-2',
                'title' => 'آسفالت و کانال سرک دارالایتام',
                'short_description' => 'زیرسازی و آسفالت ۷۸۱ متر سرک، با کانال دو طرف، در ناحیه هشتم.',
                'description' => 'پروژه آسفالت و زیرسازی سرک دارالایتام به طول ۷۸۱ متر و عرض ۱۰.۵ متر همراه با کانال دو طرف. آفرگشایی آن در حمل ۱۴۰۵ برگزار شده است.',
                'location' => 'ناحیه هشتم، سرک دارالایتام',
                'benefits' => 'زیرسازی سرک و دفع آب باران با کانال دو طرف.',
                'start_date' => null,
                'status_publish' => PublishStatus::NotStarted,
            ],
            [
                'category' => 'project-category-3',
                'title' => 'لوحه‌های آدرس‌دهی نواحی پانزده‌گانه',
                'short_description' => 'نصب لوحه آدرس در سرک‌ها و بلوارهای شهر، با پیشرفت حدود ۹۰ درصد.',
                'description' => 'نصب لوایح آدرس‌دهی با اندازه‌های مختلف در ابتدای سرک‌های عمومی، جاده‌های فرعی و بلوارها. ارزش پروژه بیش از ۳ میلیون افغانی است و در حمل ۱۴۰۵ حدود ۹۰ درصد تکمیل شده بود.',
                'location' => 'نواحی پانزده‌گانه شهر هرات',
                'benefits' => 'آدرس‌یابی خانه‌ها، دکان‌ها و سرک‌های شهر.',
                'start_date' => '2026-04-11',
                'status_publish' => PublishStatus::InProgress,
            ],
            [
                'category' => 'project-category-1',
                'title' => 'آسفالت تخت صفر تا پوهنتون غیاثیه',
                'short_description' => 'سرک ۲۰۰۰ متری با پلچک، به هزینه حدود ۲۳.۷ میلیون افغانی.',
                'description' => 'آسفالت سرک تخت صفر الی پوهنتون غیاثیه به طول ۲۰۰۰ متر و عرض ۷ متر همراه با پلچک. هزینه اعلام‌شده حدود ۲۳٬۷۴۸٬۵۰۰ افغانی از بودجه انکشافی شاروالی است. کار در اسد ۱۴۰۴ آغاز شده است.',
                'location' => 'مسیر تخت صفر تا پوهنتون غیاثیه، شهر هرات',
                'benefits' => 'سرک پخته و پلچک در مسیر پوهنتون غیاثیه.',
                'start_date' => '2025-07-26',
                'status_publish' => PublishStatus::InProgress,
            ],
            [
                'category' => 'project-category-2',
                'title' => 'آسفالت کوچه زین‌العابدین حوض کرباس',
                'short_description' => 'کوچه ۳۴۵ متری ناحیه هفتم با کانال دو طرف.',
                'description' => 'آسفالت کوچه زین‌العابدین حوض کرباس به طول ۳۴۵ متر و عرض ۸ متر همراه با کانال دو طرف. هزینه بیش از ۹.۵ میلیون افغانی. کار در سرطان ۱۴۰۴ آغاز شده است.',
                'location' => 'ناحیه هفتم، کوچه زین‌العابدین حوض کرباس',
                'benefits' => 'پخته شدن کوچه و جمع شدن آب سطحی در کانال.',
                'start_date' => '2025-07-09',
                'status_publish' => PublishStatus::InProgress,
            ],
            [
                'category' => 'project-category-1',
                'title' => 'آسفالت خواجه کله تا پایان‌آب',
                'short_description' => 'لین شرق سرک به طول ۳۲۰۰ متر در نواحی هفتم و چهاردهم.',
                'description' => 'آسفالت لین شرق سرک خواجه کله الی پایان‌آب به طول ۳۲۰۰ متر و عرض ۱۰.۵ متر از بودجه انکشافی شاروالی. شاروال هرات در حمل ۱۴۰۴ از جریان کار بازدید کرده است.',
                'location' => 'نواحی هفتم و چهاردهم، سرک خواجه کله تا پایان‌آب',
                'benefits' => 'کاهش گرد و سهولت رفت‌وآمد در این مسیر.',
                'start_date' => '2025-04-10',
                'status_publish' => PublishStatus::InProgress,
            ],
            [
                'category' => 'project-category-1',
                'title' => 'آسفالت تلاب علیا (ابوالولید)',
                'short_description' => 'داوطلبی آسفالت همراه با کانال، سرک باز و پلچک در ناحیه دوازدهم.',
                'description' => 'پروژه آسفالت تلاب علیا، ساحه ابوالولید، با کانال دو طرف، سرک باز و پلچک. اعلان داوطلبی آن در حمل ۱۴۰۵ برای ناحیه دوازدهم نشر شده است.',
                'location' => 'ناحیه دوازدهم، تلاب علیا',
                'benefits' => 'سرک پخته و کانال در ساحه ابوالولید.',
                'start_date' => null,
                'status_publish' => PublishStatus::NotStarted,
            ],
            [
                'category' => 'project-category-4',
                'title' => 'چاه و آبیاری پل رنگینه تا جکان',
                'short_description' => 'حفر یک حلقه چاه و آبیاری بلوار این سرک در ناحیه ششم.',
                'description' => 'پروژه حفر یک حلقه چاه همراه با آبیاری بلوار سرک پل رنگینه الی جکان. اعلان داوطلبی آن در حمل ۱۴۰۵ برای ناحیه ششم نشر شده است.',
                'location' => 'ناحیه ششم، سرک پل رنگینه تا جکان',
                'benefits' => 'آبیاری بلوار و سرسبزی این مسیر.',
                'start_date' => null,
                'status_publish' => PublishStatus::NotStarted,
            ],
            [
                'category' => 'project-category-1',
                'title' => 'آسفالت سرک دوازده‌متری زین‌العابدین',
                'short_description' => 'این سرک در ناحیه ششم افتتاح و به بهره‌برداری سپرده شده است.',
                'description' => 'شاروالی هرات از افتتاح و بهره‌برداری پروژه آسفالت سرک ۱۲ متری زین‌العابدین در ناحیه ششم گزارش داده است.',
                'location' => 'ناحیه ششم، سرک زین‌العابدین',
                'benefits' => 'سرک پخته برای رفت‌وآمد باشندگان ناحیه ششم.',
                'start_date' => null,
                'status_publish' => PublishStatus::Completed,
            ],
        ];
    }
}
