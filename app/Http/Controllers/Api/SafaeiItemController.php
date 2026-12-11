<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * GET /api/safaei/items (?category_id=)
 *
 * The sanitation (صفایی) records of the admin panel — title, description,
 * annual fee and payment condition, with their category and files — for
 * the mobile app's "official tariff" page. Only active records of active
 * categories.
 */
class SafaeiItemController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $items = DB::table('safaei as s')
            ->join('safaei_category as c', 'c.id', '=', 's.safaei_category_id')
            ->whereNull('s.deleted_at')
            ->where('s.status', 'active')
            ->whereNull('c.deleted_at')
            ->where('c.status', 'active')
            ->when($request->filled('category_id'), fn ($q) => $q->where('c.id', $request->integer('category_id')))
            ->orderBy('c.name')
            ->orderBy('s.id')
            ->select([
                's.id', 's.title', 's.lang', 's.description', 's.annual_fee', 's.payment_condition', 's.created_at',
                'c.id as category_id', 'c.name as category_name',
            ])
            ->paginate($this->perPage($request))
            ->withQueryString();

        $files = DB::table('safaei_photo')
            ->whereIn('safaei_id', $items->getCollection()->pluck('id'))
            ->whereNotNull('file_path')
            ->orderBy('id')
            ->get()
            ->groupBy('safaei_id');

        return $this->paginated($items, fn (object $item) => [
            'id' => (int) $item->id,
            'title' => $item->title,
            'lang' => $item->lang,
            'description' => $item->description,
            'annual_fee' => $item->annual_fee,
            'payment_condition' => $item->payment_condition,
            'category' => ['id' => (int) $item->category_id, 'name' => $item->category_name],
            'files' => ($files->get($item->id) ?? collect())->map(function (object $file) {
                $path = str_replace('\\', '/', (string) $file->file_path);

                return [
                    'id' => (int) $file->id,
                    'name' => basename($path),
                    'url' => $this->viewUrl(str_starts_with($path, 'http') ? $path : 'storage/'.ltrim($path, '/')),
                    'is_image' => in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true),
                ];
            })->values(),
            'created_at' => $this->iso($item->created_at),
        ]);
    }
}
