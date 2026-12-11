<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParticipationStoreValidation extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            // Photo from the phone: JPG / PNG / WebP, size limit from config/uploads.php (never SVG or other files).
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('uploads.image_max_kb', 5120)],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'decimal:0,8'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'decimal:0,8'],
            'full_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()۰-۹٠-٩]{7,20}$/u'],
            'district_id' => ['nullable', 'exists:districts,id'],
        ];
    }
}
