<?php

namespace App\Http\Requests\Concerns;

use App\Support\AccessCatalog;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ValidatesAccountAccess
{
    /**
     * @return array<string, mixed>
     */
    protected function accountAccessRules(): array
    {
        return [
            'account_type' => ['required', 'in:super_admin,user'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['array'],
            'permissions.*.*' => ['string', Rule::in(['view', 'create', 'update', 'delete'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function accountAccessMessages(): array
    {
        return [
            'account_type.required' => __('access.type_required'),
            'account_type.in' => __('access.type_invalid'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $type = (string) $this->input('account_type');
            $actor = $this->user();

            if ($type === 'super_admin' && $actor !== null && ! $actor->isSuperAdmin()) {
                $validator->errors()->add('account_type', __('access.super_admin_only'));
            }

            if ($type !== 'user') {
                return;
            }

            $slugs = AccessCatalog::slugsFromInput((array) $this->input('permissions', []));

            if ($slugs === []) {
                $validator->errors()->add('permissions', __('access.permissions_required'));

                return;
            }

            if ($actor === null || $actor->isSuperAdmin()) {
                return;
            }

            foreach ($slugs as $slug) {
                [$module, $action] = array_pad(explode('.', $slug, 2), 2, '');

                if (! $actor->allows($module, $action)) {
                    $validator->errors()->add('permissions', __('access.permissions_exceed'));

                    return;
                }
            }
        });
    }
}
