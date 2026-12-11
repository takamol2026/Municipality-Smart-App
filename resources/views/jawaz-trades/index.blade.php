@extends('layouts.main')

@section('title', __('tariffs.trades'))
@section('page-title', __('tariffs.trades'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item">{{ __('tariffs.title') }}</li>
    <li class="breadcrumb-item active">{{ __('tariffs.trades') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('common.search') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('jawaz-trades.index') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="group" class="form-label">{{ __('tariffs.group') }}</label>
                            <select name="group" id="group" class="form-select">
                                <option value="">{{ __('tariffs.all_groups') }}</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" @selected((string) request('group') === (string) $group->id)>{{ $group->number }}. {{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="name" class="form-label">{{ __('common.name') }}</label>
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
                            <a href="{{ route('jawaz-trades.index') }}" class="btn btn-light">{{ __('common.clear') }}</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('tariffs.trades') }}</h5>
                    @allows('jawaz-trades', 'create')
                        <a href="{{ route('jawaz-trades.create', ['group' => request('group')]) }}" class="btn btn-sm btn-success">{{ __('tariffs.trade_create') }}</a>
                    @endallows
                </div>
                <div class="card-body">
                    @include('tariffs.partials.alerts')
                    <p class="text-muted small">{{ __('tariffs.categories_help') }} {{ __('tariffs.inactive_hidden') }}</p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('tariffs.group') }}</th>
                                    <th>{{ __('common.name') }}</th>
                                    <th class="text-nowrap">{{ __('tariffs.category_n', ['n' => 1]) }}</th>
                                    <th class="text-nowrap">{{ __('tariffs.category_n', ['n' => 2]) }}</th>
                                    <th class="text-nowrap">{{ __('tariffs.category_n', ['n' => 3]) }}</th>
                                    <th>{{ __('common.status') }}</th>
                                    <th>{{ __('common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($trades as $trade)
                                    <tr>
                                        <td class="text-nowrap">{{ $trade->group?->number }}. {{ $trade->group?->name }}</td>
                                        <td style="min-width: 240px">
                                            {{ $trade->name }}
                                            @if ($trade->name_en)
                                                <div class="small text-muted" dir="ltr">{{ $trade->name_en }}</div>
                                            @endif
                                        </td>
                                        <td dir="ltr">{{ number_format($trade->price_1) }}</td>
                                        <td dir="ltr">{{ number_format($trade->price_2) }}</td>
                                        <td dir="ltr">{{ number_format($trade->price_3) }}</td>
                                        <td>
                                            <span class="badge {{ $trade->status === \App\Enums\RecordStatus::Active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $trade->status === \App\Enums\RecordStatus::Active ? __('common.active') : __('common.inactive') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                @allows('jawaz-trades', 'update')
                                                    <a href="{{ route('jawaz-trades.edit', $trade) }}" class="btn btn-sm btn-primary">{{ __('common.edit') }}</a>
                                                @endallows
                                                @allows('jawaz-trades', 'delete')
                                                    <form action="{{ route('jawaz-trades.destroy', $trade) }}" method="POST" onsubmit="return confirm(@json(__('tariffs.trade_delete_confirm')))">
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
                                        <td colspan="7" class="text-center text-muted py-4">{{ __('common.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($trades->hasPages())
                        <div class="mt-3">{{ $trades->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
