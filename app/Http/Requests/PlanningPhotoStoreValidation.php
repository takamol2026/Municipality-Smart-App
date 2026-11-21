<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanningPhotoStoreValidation extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $districtId = $this->route('district')?->id;
        $maxKb = (int) config('uploads.planning_image_max_kb', 102400);

        return [
            'subject' => ['required', 'in:district,passage'],
            'planning_passage_id' => [
                'nullable',
                'integer',
                'required_if:subject,passage',
                Rule::exists('planning_passages', 'id')->where(
                    fn ($query) => $query->where('district_id', $districtId)->whereNull('deleted_at')
                ),
            ],
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,bmp', 'max:'.$maxKb],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subject.required' => __('planning.subject_required'),
            'subject.in' => __('planning.subject_invalid'),
            'planning_passage_id.required_if' => __('planning.passage_required'),
            'planning_passage_id.exists' => __('planning.passage_invalid'),
            'photo.required' => __('planning.photo_required'),
            'photo.mimes' => __('planning.photo_mimes'),
            'photo.max' => __('planning.photo_max'),
            'photo.uploaded' => __('planning.upload_failed'),
        ];
    }
}
