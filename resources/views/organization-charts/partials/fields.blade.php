@php
    $chart = $chart ?? null;
@endphp

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="image" class="form-label">{{ __('organization_charts.image') }} @unless ($chart)<span class="text-danger">*</span>@endunless</label>
    </div>
    <div class="col-lg-10">
        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" @unless ($chart) required @endunless>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($chart?->image)
            <img src="{{ asset('storage/'.$chart->image) }}" alt="{{ __('organization_charts.title') }}" class="img-thumbnail mt-2" style="max-height: 160px;">
        @endif
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label for="description" class="form-label">{{ __('organization_charts.description') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-10">
        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="{{ __('organization_charts.description_placeholder') }}" required>{{ old('description', $chart?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-2">
        <label class="form-label">{{ __('common.status') }} <span class="text-danger">*</span></label>
    </div>
    <div class="col-lg-4">
        <div class="form-check form-check-inline form-radio-success">
            <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status_active" value="active" @checked(old('status', $chart?->status?->value ?? 'active') === 'active')>
            <label class="form-check-label" for="status_active">{{ __('common.active') }}</label>
        </div>
        <div class="form-check form-check-inline form-radio-danger">
            <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status_inactive" value="inactive" @checked(old('status', $chart?->status?->value) === 'inactive')>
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
        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $chart?->sort_order ?? 0) }}" min="0">
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
