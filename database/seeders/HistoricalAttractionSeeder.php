<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\HistoricalAttraction;
use App\Models\HistoricalAttractionCategory;
use App\Support\StoredImage;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class HistoricalAttractionSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = HistoricalAttractionCategory::query()
            ->where('slug', 'like', 'historical-category-%')
            ->pluck('id', 'slug');

        $attractions = $this->attractions();

        foreach ($attractions as $index => $attraction) {
            $number = $index + 1;
            $categoryId = $categories[$attraction['category']] ?? null;

            if (! $categoryId) {
                throw new RuntimeException('ابتدا HistoricalAttractionCategorySeeder را اجرا کنید.');
            }

            $values = [
                'historical_attraction_category_id' => $categoryId,
                'name' => $attraction['name'],
                'lang' => Language::Dari,
                'short_description' => $attraction['short_description'],
                'description' => $attraction['description'],
                'history' => $attraction['history'],
                'address' => $attraction['address'],
                'location' => $attraction['location'],
                'latitude' => $attraction['latitude'],
                'longitude' => $attraction['longitude'],
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ];

            $image = $this->storeImage($number);

            if ($image) {
                $values['image'] = $image;
            }

            $this->upsert(HistoricalAttraction::class, ['slug' => "historical-{$number}"], $values);
        }

        HistoricalAttraction::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'historical-'.$number,
                range(1, count($attractions))
            ))
            ->delete();
    }

    /**
     * عکس همان بنا را از database/seeders/images روی دیسک public می‌گذارد.
     * شماره‌های ۹، ۱۰ و ۱۳ عکس آزادِ قابل‌اعتماد ندارند و خالی می‌مانند.
     */
    private function storeImage(int $number): ?string
    {
        $filename = "historical-{$number}.jpg";
        $source = database_path('seeders/images/historical-attractions/'.$filename);

        if (! is_file($source)) {
            return null;
        }

        $relative = 'historical-attractions/'.$filename;
        $disk = Storage::disk('public');
        $disk->put($relative, file_get_contents($source));
        StoredImage::compressFile($disk->path($relative));

        return $relative;
    }

    /**
     * آثار تاریخی شناخته‌شده هرات. مختصات از منابع عمومی یا مرکز تقریبی همان ساحه است.
     *
     * @return list<array{category: string, name: string, short_description: string, description: string, history: string, address: string, location: string, latitude: string, longitude: string}>
     */
    private function attractions(): array
    {
        return [
            [
                'category' => 'historical-category-1',
                'name' => 'ارگ هرات (قلعه اختیارالدین)',
                'short_description' => 'دژ تاریخی مرکز شهر هرات که موزیم هرات در آن قرار دارد.',
                'description' => 'ارگ هرات یا قلعه اختیارالدین بر بلندی مرکز شهر، نزدیک مسجد جامع، قرار دارد. برج‌ها و دیوارهای خشتی آن از دور دیده می‌شود و امروز موزیم آثار دوره‌های غزنوی، غوری و تیموری در داخل قلعه است.',
                'history' => 'بنای نخست قلعه به دوران باستان نسبت داده می‌شود. در دوره کرتیان، اختیارالدین آن را مرمت کرد و به نام او شهرت یافت. در دوره شاهرخ تیموری بخشی از برج‌ها کاشی‌کاری شد. قلعه در دهه‌های اخیر مرمت شده و برای بازدید باز است.',
                'address' => 'مرکز شهر، پای حصار، شهر هرات',
                'location' => 'شهر کهنه هرات',
                'latitude' => '34.34583000',
                'longitude' => '62.18861000',
            ],
            [
                'category' => 'historical-category-2',
                'name' => 'مسجد جامع هرات',
                'short_description' => 'مسجد جامع بزرگ شهر کهنه، با صحن، ایوان و کاشی‌کاری فیروزه‌ای.',
                'description' => 'مسجد جامع در خیابان شرافت و کنار بازار کهنه قرار دارد. صحن وسیع، گنبدها، رواق‌ها و کتیبه‌های کوفی و ثلث از شاخصه‌های آن است و هنوز مسجد فعال شهر است.',
                'history' => 'سلطان غیاث‌الدین غوری در حدود سال ۱۲۰۰ میلادی بنای مسجد را گذاشت. شاهرخ تیموری آن را مرمت و نمای صحن را با کاشی آراست. شکل امروزین بنا حاصل مرمت‌های سده‌های بعد، از جمله سده بیستم، است.',
                'address' => 'خیابان شرافت، نزدیک بازار کهنه، شهر هرات',
                'location' => 'شهر کهنه هرات',
                'latitude' => '34.34306000',
                'longitude' => '62.19583000',
            ],
            [
                'category' => 'historical-category-3',
                'name' => 'مناره‌های مصلی هرات',
                'short_description' => 'مناره‌های کاشی‌کاری دوره تیموری در شمال شهر کهنه.',
                'description' => 'مناره‌های مصلی با کاشی لاجوردی و کتیبه کوفی، بلندترین یادگار مجموعه تیموری در شمال هرات‌اند. پنج پایه هنوز ایستاده است و یکی آسیب دیده. ارتفاع باقی‌مانده حدود سی متر است.',
                'history' => 'این مناره‌ها بخشی از مسجد و مدرسه گوهرشاد و مدرسه‌های دوره سلطان حسین بایقرا بودند که از سال ۱۴۱۷ میلادی ساخته شدند. بخش بزرگ مجموعه در سال ۱۸۸۵ ویران شد و زلزله سال ۱۹۳۱ مناره‌های دیگری را فروریخت.',
                'address' => 'شمال شهر کهنه، مجموعه مصلی، شهر هرات',
                'location' => 'مصلی هرات',
                'latitude' => '34.35980000',
                'longitude' => '62.18560000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'آرامگاه گوهرشاد بیگم',
                'short_description' => 'گنبد کاشی‌کاری‌شده گوهرشاد در میان مجموعه مصلی.',
                'description' => 'آرامگاه گوهرشاد بیگم در مرکز مجموعه مصلی است. گنبد ترک‌دار آن کتیبه کوفی دارد و در باغ مشهور به باغ زنانه قرار گرفته است. گوهرشاد و شماری از اعضای خانواده‌اش در همین‌جا آرمیده‌اند.',
                'history' => 'گوهرشاد، همسر شاهرخ تیموری، از سال ۱۴۱۷ ساخت مسجد و مدرسه مصلی را آغاز کرد. آرامگاه او از معدود بناهای تقریباً سالم آن مجموعه است که پس از ویرانی سال ۱۸۸۵ برجای مانده.',
                'address' => 'مجموعه مصلی، شمال شهر کهنه، شهر هرات',
                'location' => 'مصلی هرات',
                'latitude' => '34.35917000',
                'longitude' => '62.18611000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'گازرگاه (آرامگاه خواجه عبدالله انصاری)',
                'short_description' => 'زیارت پیر هرات در شمال‌شرق شهر، با سنگ‌نوشته‌های کهن.',
                'description' => 'گازرگاه شریف مزار خواجه عبدالله انصاری، شاعر و عارف قرن پنجم هجری، است. بنا از سنگ و خشت است و کاشی آبی و طلایی و خطوط کوفی و ثلث دارد. سنگ هفت‌قلم از آثار حکاکی این مجموعه است.',
                'history' => 'بارگاه کنونی به دستور شاهرخ تیموری ساخته شد. ارادت خاندان تیموری به پیر هرات این‌جا را به مرکز زیارت و عرفان شهر بدل کرد و هنوز زائران، به‌ویژه روزهای جمعه، به گازرگاه می‌آیند.',
                'address' => 'قریه گازرگاه، شمال‌شرق شهر هرات',
                'location' => 'گازرگاه',
                'latitude' => '34.37360000',
                'longitude' => '62.23940000',
            ],
            [
                'category' => 'historical-category-5',
                'name' => 'پل مالان',
                'short_description' => 'پل تاریخی خشت و سنگ روی هریرود، در راه قدیم هرات به قندهار.',
                'description' => 'پل مالان با طاق‌های قوسی، مسیر کاروان‌های جنوب را به شهر هرات وصل می‌کرد. طول آن حدود ۲۳۰ متر است و از خشت، سنگ و ساروج ساخته شده. هنوز قابل بازدید است و به مرمت نیاز دارد.',
                'history' => 'تاریخ دقیق ساخت محل اختلاف است و آن را به دوره تیموری یا صفوی نسبت می‌دهند. این پل سال‌ها گذر اصلی میان هرات و ولایت‌های جنوبی بود.',
                'address' => 'جاده قدیم هرات–قندهار، روی هریرود',
                'location' => 'جنوب شهر هرات',
                'latitude' => '34.30150000',
                'longitude' => '62.19800000',
            ],
            [
                'category' => 'historical-category-6',
                'name' => 'بازار چهارسوق',
                'short_description' => 'بازار سرپوشیده شهر کهنه با راسته‌های اصناف.',
                'description' => 'چهارسوق در قلب شهر کهنه، کمتر از یک کیلومتر دورتر از ارگ، قرار دارد. سقف‌های گنبدی و گذرهای باریک آن هنوز بازار زنده پارچه، زیور و صنایع دستی است.',
                'history' => 'در دوره تیموری و صفوی، چهارسوق مرکز دادوستد ابریشم، ادویه و فرش بود و کاروان‌هایی از هند، ایران و آسیای میانه به آن می‌رسیدند. راسته‌هایی مانند مسگرها و زرگرها در همین بازار جا داشتند.',
                'address' => 'بازار شهر کهنه، مرکز شهر هرات',
                'location' => 'شهر کهنه هرات',
                'latitude' => '34.34420000',
                'longitude' => '62.19300000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'آرامگاه عبدالرحمن جامی',
                'short_description' => 'مزار شاعر قرن نهم در انتهای خیابان جامی.',
                'description' => 'آرامگاه نورالدین عبدالرحمن جامی بنایی ساده با کاشی آبی است و باغ و فضای سبز دور آن را گرفته. مردم هرات، به‌ویژه شنبه‌ها، برای زیارت به این‌جا می‌آیند.',
                'history' => 'جامی سال‌های پایانی عمر را در هرات گذراند. پس از وفات او در قرن نهم هجری، به خواست امیر علی‌شیر نوایی بارگاهی برایش ساخته شد.',
                'address' => 'انتهای خیابان جامی، شهر هرات',
                'location' => 'شمال شهر هرات',
                'latitude' => '34.35180000',
                'longitude' => '62.19880000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'آرامگاه امام فخرالدین رازی',
                'short_description' => 'مزار مفسر و متکلم قرن ششم در شمال‌غرب شهر.',
                'description' => 'آرامگاه فخرالدین رازی بنایی ساده در شمال‌غرب هرات است. رازی در دوره غوریان در این شهر زیست و در تفسیر و کلام شهرت داشت.',
                'history' => 'فخرالدین رازی در قرن ششم هجری در هرات درگذشت. مزار او از دیرباز زیارتگاه علاقه‌مندان تفسیر و فلسفه اسلامی است.',
                'address' => 'شمال‌غرب شهر هرات',
                'location' => 'شهر هرات',
                'latitude' => '34.35550000',
                'longitude' => '62.17650000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'آرامگاه امیر علی‌شیر نوایی',
                'short_description' => 'مزار وزیر و شاعر تیموری در میان مدرسه‌های مصلی.',
                'description' => 'مزار امیر علی‌شیر نوایی میان ویرانه‌های مدرسه‌های مجموعه مصلی قرار دارد. نوایی وزیر سلطان حسین بایقرا و از حامیان مکتب هنری هرات بود.',
                'history' => 'این آرامگاه بخشی از مجموعه مصلی دوره تیموری است که کنار مدرسه سلطان حسین بایقرا ساخته شد. بیشتر بناهای اطراف در سال ۱۸۸۵ از میان رفت و مزار نوایی برجای ماند.',
                'address' => 'مجموعه مصلی، شمال شهر کهنه، شهر هرات',
                'location' => 'مصلی هرات',
                'latitude' => '34.36000000',
                'longitude' => '62.18580000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'مقبره سلطان حسین بایقرا',
                'short_description' => 'مزار آخرین فرمانروای بزرگ تیموری هرات در مجموعه مصلی.',
                'description' => 'مقبره سلطان حسین بایقرا در شمال‌غرب مجموعه مصلی و کنار مدرسه او قرار دارد. دوره او اوج مکتب نگارگری هرات و روزگار بهزاد و نوایی بود.',
                'history' => 'مدرسه و مقبره سلطان حسین بایقرا در قرن نهم هجری در کنار مجموعه گوهرشاد ساخته شد. بنای مدرسه ویران شده و مقبره از بازمانده‌های همان مجموعه است.',
                'address' => 'مجموعه مصلی، شمال شهر کهنه، شهر هرات',
                'location' => 'مصلی هرات',
                'latitude' => '34.36040000',
                'longitude' => '62.18480000',
            ],
            [
                'category' => 'historical-category-6',
                'name' => 'شهر کهنه هرات',
                'short_description' => 'هسته چهارگوش شهر قدیم با دروازه‌های خوش، عراق، قندهار و ملک.',
                'description' => 'شهر کهنه تقریباً چهارگوش است و به نام دروازه‌ها و بازارهایش بخش شده: خوش در شرق، عراق در غرب، قندهار در جنوب و ملک در شمال. کوچه‌های آن به خانه‌های حویلی‌دار، مسجد، حمام و آب‌انبار می‌رسد.',
                'history' => 'این بافت، شهر تاریخی هرات پیش از گسترش به سوی شمال در دوره تیموری است. از سال ۲۰۰۵ نقشه شهر کهنه تهیه و شماری از خانه‌ها و بناهای عمومی آن، همراه با ارگ، مرمت شده است.',
                'address' => 'میان دروازه ملک، دروازه قندهار، دروازه عراق و دروازه خوش',
                'location' => 'شهر کهنه هرات',
                'latitude' => '34.34380000',
                'longitude' => '62.19450000',
            ],
            [
                'category' => 'historical-category-2',
                'name' => 'مسجد خرقه مبارکه',
                'short_description' => 'مسجد تاریخی پای حصار، نزدیک ارگ هرات.',
                'description' => 'مسجد خرقه مبارکه در محله پای حصار و نزدیک قلعه اختیارالدین قرار دارد و از مساجد شناخته‌شده شهر کهنه است.',
                'history' => 'این مسجد در بافت تاریخی پای حصار، کنار ارگ و بازار کهنه، برجا مانده و هنوز از جاهای زیارتی و بازدید شهر است.',
                'address' => 'پای حصار، شهر کهنه هرات',
                'location' => 'شهر کهنه هرات',
                'latitude' => '34.34620000',
                'longitude' => '62.19180000',
            ],
            [
                'category' => 'historical-category-4',
                'name' => 'زیارت چشت شریف',
                'short_description' => 'زیارتگاه خواجه مودود چشتی در شهرستان چشت شریف ولایت هرات.',
                'description' => 'چشت شریف در شرق ولایت هرات زادگاه طریقت چشتیه است. زیارت خواجه مودود چشتی و مجموعه تاریخی اطراف آن از مقاصد زیارتی ولایت است.',
                'history' => 'طریقت چشتیه از این ناحیه برخاست و از قرن ششم هجری به هند و دیگر سرزمین‌ها گسترش یافت. بنای زیارت در شهرستان چشت شریف همچنان پابرجاست.',
                'address' => 'شهرستان چشت شریف، ولایت هرات',
                'location' => 'ولسوالی چشت شریف',
                'latitude' => '34.44500000',
                'longitude' => '63.95700000',
            ],
        ];
    }
}
