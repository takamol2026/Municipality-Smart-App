@php
    $group = $group ?? null;
@endphp

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="number" class="form-label">{{ __('tariffs.group_number') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-4">
        <input type="number" name="number" id="number" class="form-control @error('number') is-invalid @enderror" value="{{ old('number', $group?->number) }}" min="1" max="999" required>
        @error('number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="name" class="form-label">{{ __('tariffs.name_fa') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $group?->name) }}" maxlength="255" required>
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
        <input type="text" name="name_en" id="name_en" dir="ltr" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en', $group?->name_en) }}" maxlength="255">
        <div class="form-text">{{ __('tariffs.name_en_help') }}</div>
        @error('name_en')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label class="form-label">{{ __('common.status') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <div class="form-check form-check-inline form-radio-success">
            <input class="form-check-input" type="radio" name="status" id="status_active" value="active" @checked(old('status', $group?->status?->value ?? 'active') === 'active')>
            <label class="form-check-label" for="status_active">{{ __('common.active') }}</label>
        </div>
        <div class="form-check form-check-inline form-radio-danger">
            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" @checked(old('status', $group?->status?->value) === 'inactive')>
            <label class="form-check-label" for="status_inactive">{{ __('common.inactive') }}</label>
        </div>
        @error('status')
            <div class="text-danger small d-block mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
