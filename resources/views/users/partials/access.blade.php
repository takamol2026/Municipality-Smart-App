@php
    $accountType = old('account_type', isset($user) ? ($user->isSuperAdmin() ? 'super_admin' : 'user') : 'user');
    $selectedPermissions = old('permissions', isset($user) ? $user->permissionMap() : []);
    $selectedPermissions = is_array($selectedPermissions) ? $selectedPermissions : [];
    $actor = auth()->user();
    $isActorSuperAdmin = (bool) $actor?->isSuperAdmin();
    $modules = \App\Support\AccessCatalog::modules();
@endphp

<div class="row mb-3">
    <div class="col-lg-2">
        <label class="form-label">{{ __('access.type') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        @if ($isActorSuperAdmin)
            <div class="form-check mb-2">
                <input class="form-check-input @error('account_type') is-invalid @enderror" type="radio" name="account_type" id="account_type_super_admin" value="super_admin" @checked($accountType === 'super_admin')>
                <label class="form-check-label" for="account_type_super_admin">{{ __('access.super_admin') }}</label>
                <div class="text-muted small">{{ __('access.super_admin_help') }}</div>
            </div>
        @endif
        <div class="form-check">
            <input class="form-check-input @error('account_type') is-invalid @enderror" type="radio" name="account_type" id="account_type_user" value="user" @checked($accountType === 'user' || ! $isActorSuperAdmin)>
            <label class="form-check-label" for="account_type_user">{{ __('access.user') }}</label>
            <div class="text-muted small">{{ __('access.user_help') }}</div>
        </div>
        @error('account_type')
            <div class="text-danger small d-block mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3" id="permission-matrix" @if ($accountType === 'super_admin') hidden @endif>
    <div class="col-lg-2">
        <label class="form-label">{{ __('access.permissions') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        @error('permissions')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
        <div class="table-responsive border rounded">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('access.page') }}</th>
                        @foreach (['view', 'create', 'update', 'delete'] as $action)
                            <th class="text-center">{{ __('access.actions.'.$action) }}</th>
                        @endforeach
                        <th class="text-center">{{ __('access.all') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modules as $module => $definition)
                        @php
                            $visibleActions = array_values(array_filter(
                                $definition['actions'],
                                fn (string $action): bool => $isActorSuperAdmin || ($actor?->allows($module, $action) ?? false)
                            ));
                        @endphp
                        @if ($visibleActions !== [])
                            <tr>
                                <td>{{ __($definition['label']) }}</td>
                                @foreach (['view', 'create', 'update', 'delete'] as $action)
                                    <td class="text-center">
                                        @if (in_array($action, $visibleActions, true))
                                            <input
                                                class="form-check-input permission-box"
                                                type="checkbox"
                                                name="permissions[{{ $module }}][]"
                                                value="{{ $action }}"
                                                data-module="{{ $module }}"
                                                aria-label="{{ __($definition['label']) }} {{ __('access.actions.'.$action) }}"
                                                @checked(in_array($action, (array) ($selectedPermissions[$module] ?? []), true))
                                            >
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <input class="form-check-input permission-row" type="checkbox" data-module="{{ $module }}" aria-label="{{ __('access.all') }} {{ __($definition['label']) }}">
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            const matrix = document.getElementById('permission-matrix');
            const superAdmin = document.getElementById('account_type_super_admin');
            const standardUser = document.getElementById('account_type_user');

            const syncMatrix = function () {
                const show = !superAdmin || (standardUser && standardUser.checked);
                matrix.hidden = !show;
                matrix.querySelectorAll('input').forEach(function (input) {
                    input.disabled = !show;
                });
            };

            document.querySelectorAll('[name="account_type"]').forEach(function (input) {
                input.addEventListener('change', syncMatrix);
            });

            document.querySelectorAll('.permission-row').forEach(function (rowToggle) {
                const module = rowToggle.dataset.module;
                const boxes = Array.from(document.querySelectorAll('.permission-box[data-module="' + module + '"]'));

                const syncRow = function () {
                    rowToggle.checked = boxes.length > 0 && boxes.every(function (box) { return box.checked; });
                };

                rowToggle.addEventListener('change', function () {
                    boxes.forEach(function (box) { box.checked = rowToggle.checked; });
                });

                boxes.forEach(function (box) {
                    box.addEventListener('change', syncRow);
                });

                syncRow();
            });

            syncMatrix();
        })();
    </script>
@endpush
