<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BackupRestoreConfirmRequest extends FormRequest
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
            'confirm_again' => ['accepted'],
            'confirmation' => ['required', 'string', Rule::in([__('backups.confirm_word')])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'confirm_again.accepted' => __('backups.confirm_again_required'),
            'confirmation.required' => __('backups.confirm_word_mismatch'),
            'confirmation.in' => __('backups.confirm_word_mismatch'),
        ];
    }
}
