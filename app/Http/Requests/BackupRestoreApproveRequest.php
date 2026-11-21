<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class BackupRestoreApproveRequest extends FormRequest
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
            'password' => ['required', 'string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();

            if ($user === null || ! Hash::check((string) $this->input('password'), (string) $user->password)) {
                $validator->errors()->add('password', __('backups.password_invalid'));
            }
        });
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
            'password.required' => __('backups.password_invalid'),
        ];
    }
}
