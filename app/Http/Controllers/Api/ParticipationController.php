<?php

namespace App\Http\Controllers\Api;

use App\Enums\ParticipationStatus;
use App\Http\Requests\ParticipationStoreValidation;
use App\Models\Participation;
use App\Support\StoredImage;
use Illuminate\Http\JsonResponse;

class ParticipationController extends ApiController
{
    public function store(ParticipationStoreValidation $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['status'] = ParticipationStatus::Pending;

        if ($request->hasFile('image')) {
            $validated['image'] = StoredImage::store($request->file('image'), 'participations');
        }

        $participation = Participation::query()->create($validated);
        $participation->load('district');

        return response()->json([
            'message' => __('participations.saved'),
            'data' => [
                'id' => $participation->id,
                'title' => $participation->title,
                'description' => $participation->description,
                'image_url' => $this->fileUrl($participation->image),
                'latitude' => $participation->latitude,
                'longitude' => $participation->longitude,
                'full_name' => $participation->full_name,
                'phone' => $participation->phone,
                'district' => $participation->district ? [
                    'id' => $participation->district->id,
                    'name' => $participation->district->name,
                ] : null,
                'status' => $participation->status->value,
                'status_label' => $participation->status->label(),
                'created_at' => $participation->created_at?->toIso8601String(),
            ],
        ], 201);
    }
}
