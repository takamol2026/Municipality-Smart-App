<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanningPassageStoreValidation extends FormRequest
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

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('planning_passages', 'name')->where(
                    fn ($query) => $query->where('district_id', $districtId)->whereNull('deleted_at')
                ),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('planning.passage_name_required'),
            'name.unique' => __('planning.passage_name_unique'),
        ];
    }
}
