@php
    $zone = $zone ?? null;
    $gradeOptions = function (string $kind, string $name) use ($zone, $settings) {
        return collect(config('tariffs.grades'))->map(fn ($g) => [
            'value' => $g,
            'label' => __('tariffs.grade_price', ['g' => $g, 'p' => number_format($settings['safaei_land_'.$kind.'_'.$g] ?? 0)]),
            'selected' => (int) old($name, $zone?->{$name} ?? 0) === $g,
        ]);
    };
@endphp

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="district_number" class="form-label">{{ __('tariffs.district') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-4">
        <select name="district_number" id="district_number" class="form-select @error('district_number') is-invalid @enderror" required>
            @for ($n = 1; $n <= config('tariffs.max_district'); $n++)
                <option value="{{ $n }}" @selected((int) old('district_number', $zone?->district_number ?? request('district', 1)) === $n)>{{ __('tariffs.district_n', ['n' => $n]) }}</option>
            @endfor
        </select>
        @error('district_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="location" class="form-label">{{ __('tariffs.location') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <textarea name="location" id="location" rows="4" class="form-control @error('location') is-invalid @enderror" placeholder="{{ __('tariffs.location_placeholder') }}" required>{{ old('location', $zone?->location) }}</textarea>
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@foreach (['commercial' => 'commercial_grade', 'residential' => 'residential_grade'] as $kind => $name)
    <div class="row mb-3">
        <div class="col-lg-2">
            <label for="{{ $name }}" class="form-label">{{ __('tariffs.'.$name) }} <span class="text-danger">*</span></label>
        </div>
        <div class="col-lg-6">
            <select name="{{ $name }}" id="{{ $name }}" class="form-select @error($name) is-invalid @enderror" required>
                <option value="">—</option>
                @foreach ($gradeOptions($kind, $name) as $option)
                    <option value="{{ $option['value'] }}" @selected($option['selected'])>{{ $option['label'] }}</option>
                @endforeach
            </select>
            @error($name)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
@endforeach

<div class="row mb-3">
    <div class="col-lg-2">
        <label class="form-label">{{ __('common.status') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-4">
        <div class="form-check form-check-inline form-radio-success">
            <input class="form-check-input" type="radio" name="status" id="status_active" value="active" @checked(old('status', $zone?->status?->value ?? 'active') === 'active')>
            <label class="form-check-label" for="status_active">{{ __('common.active') }}</label>
        </div>
        <div class="form-check form-check-inline form-radio-danger">
            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" @checked(old('status', $zone?->status?->value) === 'inactive')>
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
        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $zone?->sort_order ?? 0) }}" min="0">
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
