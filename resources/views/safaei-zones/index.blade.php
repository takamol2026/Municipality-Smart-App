@extends('layouts.main')

@section('title', __('tariffs.zones_list'))
@section('page-title', __('tariffs.zones_list'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item">{{ __('tariffs.title') }}</li>
    <li class="breadcrumb-item active">{{ __('tariffs.zones') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('common.search') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('safaei-zones.index') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="district" class="form-label">{{ __('tariffs.district') }}</label>
                            <select name="district" id="district" class="form-select">
                                <option value="">{{ __('tariffs.all_districts') }}</option>
                                @for ($n = 1; $n <= 15; $n++)
                                    <option value="{{ $n }}" @selected((string) request('district') === (string) $n)>{{ __('tariffs.district_n', ['n' => $n]) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="name" class="form-label">{{ __('tariffs.location') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ request('name') }}" placeholder="{{ __('tariffs.search_placeholder') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">{{ __('common.status') }}</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">{{ __('common.lang_all') }}</option>
                                <option value="active" @selected(request('status') === 'active')>{{ __('common.active') }}</option>
                                <option value="inactive" @selected(request('status') === 'inactive')>{{ __('common.inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">{{ __('common.search') }}</button>
                            <a href="{{ route('safaei-zones.index') }}" class="btn btn-light">{{ __('common.clear') }}</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('tariffs.zones_list') }}</h5>
                    @allows('safaei-zones', 'create')
                        <a href="{{ route('safaei-zones.create', ['district' => request('district')]) }}" class="btn btn-sm btn-success">{{ __('tariffs.zone_create') }}</a>
                    @endallows
                </div>
                <div class="card-body">
                    @include('tariffs.partials.alerts')
                    <p class="text-muted small">{{ __('tariffs.inactive_hidden') }}</p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('tariffs.district') }}</th>
                                    <th>{{ __('tariffs.location') }}</th>
                                    <th>{{ __('tariffs.commercial_grade') }}</th>
                                    <th>{{ __('tariffs.residential_grade') }}</th>
                                    <th>{{ __('common.status') }}</th>
                                    <th>{{ __('common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($zones as $zone)
                                    <tr>
                                        <td class="text-nowrap">{{ __('tariffs.district_n', ['n' => $zone->district_number]) }}</td>
                                        <td style="min-width: 280px">{{ $zone->location }}</td>
                                        <td class="text-nowrap">
                                            {{ __('tariffs.grade_n', ['n' => $zone->commercial_grade]) }}
                                            <div class="small text-muted" dir="ltr">{{ number_format($settings['safaei_land_commercial_'.$zone->commercial_grade] ?? 0) }} AFN/m²</div>
                                        </td>
                                        <td class="text-nowrap">
                                            {{ __('tariffs.grade_n', ['n' => $zone->residential_grade]) }}
                                            <div class="small text-muted" dir="ltr">{{ number_format($settings['safaei_land_residential_'.$zone->residential_grade] ?? 0) }} AFN/m²</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $zone->status === \App\Enums\RecordStatus::Active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $zone->status === \App\Enums\RecordStatus::Active ? __('common.active') : __('common.inactive') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                @allows('safaei-zones', 'update')
                                                    <a href="{{ route('safaei-zones.edit', $zone) }}" class="btn btn-sm btn-primary">{{ __('common.edit') }}</a>
                                                @endallows
                                                @allows('safaei-zones', 'delete')
                                                    <form action="{{ route('safaei-zones.destroy', $zone) }}" method="POST" onsubmit="return confirm(@json(__('tariffs.zone_delete_confirm')))">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">{{ __('common.delete') }}</button>
                                                    </form>
                                                @endallows
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">{{ __('common.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($zones->hasPages())
                        <div class="mt-3">{{ $zones->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
