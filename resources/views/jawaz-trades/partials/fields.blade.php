@php
    $trade = $trade ?? null;
    $selectedGroup = (int) old('jawaz_group_id', $trade?->jawaz_group_id ?? ($selectedGroup ?? 0));
@endphp

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="jawaz_group_id" class="form-label">{{ __('tariffs.group') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <select name="jawaz_group_id" id="jawaz_group_id" class="form-select @error('jawaz_group_id') is-invalid @enderror" required>
            <option value="">{{ __('tariffs.group_select') }}</option>
            @foreach ($groups as $group)
                <option value="{{ $group->id }}" @selected($selectedGroup === $group->id)>{{ $group->number }}. {{ $group->name }}</option>
            @endforeach
        </select>
        @error('jawaz_group_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="name" class="form-label">{{ __('tariffs.name_fa') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $trade?->name) }}" placeholder="{{ __('tariffs.trade_name_placeholder') }}" maxlength="500" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="name_en" class="form-label">{{ __('tariffs.name_en') }}</label>
    </div>
    <div class="col-lg-10">
        <input type="text" name="name_en" id="name_en" dir="ltr" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en', $trade?->name_en) }}" maxlength="500">
        <div class="form-text">{{ __('tariffs.name_en_help') }}</div>
        @error('name_en')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label class="form-label">{{ __('tariffs.prices') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <div class="row">
            @foreach ([1, 2, 3] as $category)
                <div class="col-md-4 mb-2">
                    <label for="price_{{ $category }}" class="form-label small">{{ __('tariffs.category_n', ['n' => $category]) }}</label>
                    <input type="number" name="price_{{ $category }}" id="price_{{ $category }}" dir="ltr" class="form-control @error('price_'.$category) is-invalid @enderror" value="{{ old('price_'.$category, $trade?->{'price_'.$category}) }}" min="0" step="1" required>
                    @error('price_'.$category)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>
        <div class="form-text">{{ __('tariffs.categories_help') }}</div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label class="form-label">{{ __('common.status') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-4">
        <div class="form-check form-check-inline form-radio-success">
            <input class="form-check-input" type="radio" name="status" id="status_active" value="active" @checked(old('status', $trade?->status?->value ?? 'active') === 'active')>
            <label class="form-check-label" for="status_active">{{ __('common.active') }}</label>
        </div>
        <div class="form-check form-check-inline form-radio-danger">
            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" @checked(old('status', $trade?->status?->value) === 'inactive')>
            <label class="form-check-label" for="status_inactive">{{ __('common.inactive') }}</label>
        </div>
        @error('status')
            <div class="text-danger small d-block mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-lg-2">
        <label for="sort_order" class="form-label">{{ __('common.sort_order') }}</label>
    </div>
    <div class="col-lg-4">
        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $trade?->sort_order ?? 0) }}" min="0">
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
