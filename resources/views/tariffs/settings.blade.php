@extends('layouts.main')

@section('title', __('tariffs.settings'))
@section('page-title', __('tariffs.settings'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item">{{ __('tariffs.title') }}</li>
    <li class="breadcrumb-item active">{{ __('tariffs.settings') }}</li>
@endsection

@php
    $canUpdate = (bool) auth()->user()?->allows('tariff-settings', 'update');
    $field = function (string $key) use ($values, $canUpdate) {
        [, $min, $max, $step] = config('tariffs.settings.'.$key);
        $value = old($key, rtrim(rtrim(number_format($values[$key], 6, '.', ''), '0'), '.'));

        return compact('key', 'min', 'max', 'step', 'value');
    };
@endphp

@section('content')
    <div class="row">
        <div class="col-12">
            @include('tariffs.partials.alerts')

            <div class="alert alert-info">
                {{ __('tariffs.intro') }}
                <div class="mt-1 small">
                    {{ __('tariffs.counts', ['zones' => $zoneCount, 'trades' => $tradeCount]) }}
                    @if ($last)
                        · {{ __('tariffs.last_updated', ['date' => $last->updated_at?->format('Y-m-d H:i'), 'user' => $last->user?->name ?? '—']) }}
                    @endif
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tariff-settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <fieldset @disabled(! $canUpdate)>
                    {{-- Safaei: rates --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">{{ __('tariffs.safaei') }} — {{ __('tariffs.rates') }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">{{ __('tariffs.rate_help') }}</p>
                            <div class="row">
                                @foreach (\App\Support\Tariffs::USES as $use)
                                    @php $f = $field('safaei_rate_'.$use); @endphp
                                    <div class="col-md-3 mb-3">
                                        <label for="{{ $f['key'] }}" class="form-label fw-semibold">{{ __('tariffs.rate_'.$use) }}</label>
                                        <div class="input-group">
                                            <input type="number" name="{{ $f['key'] }}" id="{{ $f['key'] }}" class="form-control @error($f['key']) is-invalid @enderror"
                                                   value="{{ $f['value'] }}" min="{{ $f['min'] }}" max="{{ $f['max'] }}" step="{{ $f['step'] }}" required dir="ltr">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text" dir="ltr">= × {{ rtrim(rtrim(number_format($values[$f['key']] / 100, 8, '.', ''), '0'), '.') }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Safaei: land prices by grade --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">{{ __('tariffs.safaei') }} — {{ __('tariffs.land_prices') }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">{{ __('tariffs.land_note') }}</p>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('tariffs.grade') }}</th>
                                            <th>{{ __('tariffs.land_residential') }}</th>
                                            <th>{{ __('tariffs.land_commercial') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (config('tariffs.grades') as $grade)
                                            <tr>
                                                <th>{{ __('tariffs.grade_n', ['n' => $grade]) }}</th>
                                                @foreach (['residential', 'commercial'] as $kind)
                                                    @php $f = $field('safaei_land_'.$kind.'_'.$grade); @endphp
                                                    <td>
                                                        <input type="number" name="{{ $f['key'] }}" class="form-control @error($f['key']) is-invalid @enderror"
                                                               value="{{ $f['value'] }}" min="{{ $f['min'] }}" max="{{ $f['max'] }}" step="{{ $f['step'] }}" required dir="ltr"
                                                               aria-label="{{ __('tariffs.land_'.$kind) }} {{ __('tariffs.grade_n', ['n' => $grade]) }}">
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Safaei: buildings --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">{{ __('tariffs.safaei') }} — {{ __('tariffs.buildings') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('tariffs.building_type') }}</th>
                                            <th>{{ __('tariffs.building_price') }}</th>
                                            <th>{{ __('tariffs.building_height') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (config('tariffs.building_types') as $type)
                                            <tr>
                                                <th>
                                                    {{ __('tariffs.bt.'.$type) }}
                                                    @if ($type === 'raw')
                                                        <div class="form-text fw-normal">{{ __('tariffs.raw_note') }}</div>
                                                    @endif
                                                </th>
                                                @foreach (['price', 'height'] as $part)
                                                    @php $f = $field('safaei_building_'.$type.'_'.$part); @endphp
                                                    <td>
                                                        <input type="number" name="{{ $f['key'] }}" class="form-control @error($f['key']) is-invalid @enderror"
                                                               value="{{ $f['value'] }}" min="{{ $f['min'] }}" max="{{ $f['max'] }}" step="{{ $f['step'] }}" required dir="ltr"
                                                               aria-label="{{ __('tariffs.bt.'.$type) }} {{ __('tariffs.building_'.$part) }}">
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        <tr>
                                            @php $f = $field('safaei_balcony_price'); @endphp
                                            <th>{{ __('tariffs.balcony_price') }}</th>
                                            <td>
                                                <input type="number" name="{{ $f['key'] }}" class="form-control @error($f['key']) is-invalid @enderror"
                                                       value="{{ $f['value'] }}" min="{{ $f['min'] }}" max="{{ $f['max'] }}" step="{{ $f['step'] }}" required dir="ltr"
                                                       aria-label="{{ __('tariffs.balcony_price') }}">
                                            </td>
                                            <td class="text-muted">—</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Trade licence: small shops --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">{{ __('tariffs.jawaz') }} — {{ __('tariffs.small_rule') }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">{{ __('tariffs.small_help') }}</p>
                            <div class="row">
                                @foreach (['jawaz_small_area' => 'm²', 'jawaz_small_share' => '%'] as $key => $unit)
                                    @php $f = $field($key); @endphp
                                    <div class="col-md-4 mb-3">
                                        <label for="{{ $key }}" class="form-label fw-semibold">{{ __(config('tariffs.settings.'.$key)[0]) }}</label>
                                        <div class="input-group">
                                            <input type="number" name="{{ $key }}" id="{{ $key }}" class="form-control @error($key) is-invalid @enderror"
                                                   value="{{ $f['value'] }}" min="{{ $f['min'] }}" max="{{ $f['max'] }}" step="{{ $f['step'] }}" required dir="ltr">
                                            <span class="input-group-text">{{ $unit }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @if ($canUpdate)
                        <div class="mb-4">
                            <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                            <a href="{{ route('tariff-settings.index') }}" class="btn btn-light">{{ __('common.cancel') }}</a>
                        </div>
                    @endif
                </fieldset>
            </form>
        </div>
    </div>
@endsection
