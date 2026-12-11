<?php

namespace App\Http\Controllers\Api;

use App\Enums\PlanningPhotoSubject;
use App\Models\PlanningAreaPhoto;
use App\Models\PlanningPassage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Image;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * ساحات پلانی (admin panel → planning areas) for the mobile app.
 *
 *   GET /api/planning-areas                                  districts that have planning photos
 *   GET /api/planning-areas/{district}                       the district's photos and its passages (گذرها)
 *   GET /api/planning-areas/{district}/passages/{passage}    the photos of one passage
 *   GET /api/planning-areas/photos/{photo}/{size}            the photo made smaller for phones
 *                                                            (size = thumb 480 px or large 2560 px)
 *
 * Planning photos are uploaded at their original size (up to 100 MB). A
 * phone cannot open such a file, so the app shows a smaller copy, made
 * once on first request and kept in storage/app/public/planning-areas/previews.
 * The original stays downloadable (original_url).
 */
class PlanningAreaController extends ApiController
{
    /** Preview sizes (longest edge in pixels). */
    private const SIZES = ['thumb' => 480, 'large' => 2560];

    public function index(Request $request): JsonResponse
    {
        $districts = $this->view('vw_districts')
            ->whereExists(fn ($q) => $q->select(DB::raw(1))
                ->from('planning_area_photos as p')
                ->whereColumn('p.district_id', 'vw_districts.id')
                ->whereNull('p.deleted_at'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($this->perPage($request))
            ->withQueryString();

        $ids = $districts->getCollection()->pluck('id')->map(fn ($id) => (int) $id);
        $stats = $this->statsFor($ids);

        return $this->paginated($districts, fn (object $district) => $this->districtPayload($district, $stats->get((int) $district->id)));
    }

    public function show(int $district): JsonResponse
    {
        $row = $this->findView('vw_districts', $district);

        $photos = PlanningAreaPhoto::query()
            ->where('district_id', $district)
            ->where('subject', PlanningPhotoSubject::District)
            ->latest('id')
            ->get();

        $passages = PlanningPassage::query()
            ->where('district_id', $district)
            ->withCount('photos')
            ->with(['photos' => fn ($q) => $q->latest('id')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => [
                ...$this->districtPayload($row, $this->statsFor(collect([(int) $district]))->get($district)),
                'photos' => $photos->map(fn (PlanningAreaPhoto $photo) => $this->photoPayload($photo))->values(),
                'passages' => $passages->map(fn (PlanningPassage $passage) => [
                    'id' => (int) $passage->id,
                    'name' => $passage->name,
                    'photo_count' => (int) $passage->photos_count,
                    'cover_url' => $passage->photos->first()
                        ? $this->previewUrl($passage->photos->first(), 'thumb')
                        : null,
                ])->values(),
            ],
        ]);
    }

    public function passage(int $district, int $passage): JsonResponse
    {
        $this->findView('vw_districts', $district); // only active districts

        $row = PlanningPassage::query()
            ->where('district_id', $district)
            ->findOrFail($passage);

        $photos = $row->photos()->latest('id')->get();

        return response()->json([
            'data' => [
                'id' => (int) $row->id,
                'name' => $row->name,
                'district_id' => (int) $row->district_id,
                'photo_count' => $photos->count(),
                'photos' => $photos->map(fn (PlanningAreaPhoto $photo) => $this->photoPayload($photo))->values(),
            ],
        ]);
    }

    /**
     * The photo, made smaller for phones (once; then served from storage).
     * Falls back to the original if the smaller copy cannot be made.
     */
    public function preview(int $photo, string $size): BinaryFileResponse|RedirectResponse
    {
        abort_unless(isset(self::SIZES[$size]), 404);

        $row = PlanningAreaPhoto::query()
            ->whereExists(fn ($q) => $q->select(DB::raw(1))
                ->from('vw_districts')
                ->whereColumn('vw_districts.id', 'planning_area_photos.district_id'))
            ->findOrFail($photo);

        $disk = Storage::disk('public');
        abort_unless($row->path && $disk->exists($row->path), 404);

        $relative = $this->makePreview($row, self::SIZES[$size]);
        if ($relative === null) {
            return redirect()->away(url('storage/'.ltrim($row->path, '/')));
        }

        return response()->file($disk->path($relative), [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    /** @param  Collection<int, int>  $ids */
    private function statsFor(Collection $ids): Collection
    {
        if ($ids->isEmpty()) {
            return collect();
        }

        $photos = PlanningAreaPhoto::query()
            ->whereIn('district_id', $ids)
            ->select('district_id', 'subject', DB::raw('COUNT(*) as total'), DB::raw('MAX(id) as newest'))
            ->groupBy('district_id', 'subject')
            ->get();

        $passages = PlanningPassage::query()
            ->whereIn('district_id', $ids)
            ->select('district_id', DB::raw('COUNT(*) as total'))
            ->groupBy('district_id')
            ->pluck('total', 'district_id');

        $covers = PlanningAreaPhoto::query()
            ->whereIn('id', $photos->pluck('newest'))
            ->get()
            ->keyBy('id');

        return $ids->mapWithKeys(function (int $id) use ($photos, $passages, $covers) {
            $mine = $photos->where('district_id', $id);
            $value = fn (PlanningPhotoSubject $subject) => $mine->first(
                fn ($row) => ($row->subject instanceof PlanningPhotoSubject ? $row->subject : PlanningPhotoSubject::tryFrom((string) $row->subject)) === $subject
            );
            $district = $value(PlanningPhotoSubject::District);
            $passage = $value(PlanningPhotoSubject::Passage);
            $newestId = max((int) ($district->newest ?? 0), (int) ($passage->newest ?? 0));

            return [$id => [
                'district_photo_count' => (int) ($district->total ?? 0),
                'passage_photo_count' => (int) ($passage->total ?? 0),
                'passage_count' => (int) ($passages[$id] ?? 0),
                'cover' => $covers->get($newestId),
            ]];
        });
    }

    private function districtPayload(object $district, ?array $stats): array
    {
        $cover = $stats['cover'] ?? null;

        return [
            'id' => (int) $district->id,
            'name' => $district->name,
            'number' => $district->number,
            'lang' => $district->lang,
            'image_url' => $this->viewUrl($district->image_url),
            'cover_url' => $cover ? $this->previewUrl($cover, 'thumb') : $this->viewUrl($district->image_url),
            'district_photo_count' => (int) ($stats['district_photo_count'] ?? 0),
            'passage_count' => (int) ($stats['passage_count'] ?? 0),
            'passage_photo_count' => (int) ($stats['passage_photo_count'] ?? 0),
        ];
    }

    private function photoPayload(PlanningAreaPhoto $photo): array
    {
        return [
            'id' => (int) $photo->id,
            'subject' => $photo->subject?->value,
            'passage_id' => $photo->planning_passage_id === null ? null : (int) $photo->planning_passage_id,
            'name' => pathinfo((string) $photo->original_name, PATHINFO_FILENAME),
            'thumb_url' => $this->previewUrl($photo, 'thumb'),
            'large_url' => $this->previewUrl($photo, 'large'),
            'original_url' => url('storage/'.ltrim((string) $photo->path, '/')),
            'size' => (int) $photo->size,
            'created_at' => $photo->created_at?->toIso8601String(),
        ];
    }

    private function previewUrl(PlanningAreaPhoto $photo, string $size): string
    {
        return route('api.planning-areas.photos.preview', ['photo' => $photo->id, 'size' => $size]);
    }

    /** @return string|null the preview's path on the public disk */
    private function makePreview(PlanningAreaPhoto $photo, int $edge): ?string
    {
        $disk = Storage::disk('public');
        $relative = 'planning-areas/previews/'.$photo->id.'-'.$edge.'.jpg';

        if ($disk->exists($relative)) {
            return $relative;
        }

        $source = $disk->path($photo->path);
        $info = @getimagesize($source);
        if ($info === false) {
            return null;
        }

        // Already small: no copy needed.
        if (max($info[0], $info[1]) <= $edge && $info[2] === IMAGETYPE_JPEG) {
            return $photo->path;
        }

        $lock = Cache::lock('planning-preview-'.$photo->id.'-'.$edge, 180);
        if (! $lock->get()) {
            return null; // being made by another request right now
        }

        try {
            @ini_set('memory_limit', '2048M');
            @set_time_limit(180);
            $disk->makeDirectory('planning-areas/previews');
            $target = $disk->path($relative);

            if (extension_loaded('imagick')) {
                // Imagick reads large files with little memory.
                $image = new \Imagick();
                $image->setOption('jpeg:size', $edge.'x'.$edge);
                $image->readImage($source);
                if (method_exists($image, 'autoOrient')) {
                    $image->autoOrient();
                }
                $image->thumbnailImage($edge, $edge, true);
                $image->setImageFormat('jpeg');
                $image->setImageCompressionQuality(82);
                $image->stripImage();
                $image->writeImage($target);
                $image->clear();
            } else {
                Image::load($source)
                    ->fit(Fit::Max, $edge, $edge)
                    ->quality(82)
                    ->format('jpg')
                    ->save($target);
            }

            return $disk->exists($relative) ? $relative : null;
        } catch (Throwable $exception) {
            Log::warning('Planning photo preview failed.', ['photo' => $photo->id, 'error' => $exception->getMessage()]);

            return null;
        } finally {
            $lock->release();
        }
    }
}
