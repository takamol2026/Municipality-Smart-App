@extends('layouts.main')

@section('title', __('tariffs.groups'))
@section('page-title', __('tariffs.groups'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item">{{ __('tariffs.title') }}</li>
    <li class="breadcrumb-item active">{{ __('tariffs.groups') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('tariffs.groups') }}</h5>
                    @allows('jawaz-groups', 'create')
                        <a href="{{ route('jawaz-groups.create') }}" class="btn btn-sm btn-success">{{ __('tariffs.group_create') }}</a>
                    @endallows
                </div>
                <div class="card-body">
                    @include('tariffs.partials.alerts')
                    <p class="text-muted small">{{ __('tariffs.inactive_hidden') }}</p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('tariffs.group_number') }}</th>
                                    <th>{{ __('tariffs.name_fa') }}</th>
                                    <th>{{ __('tariffs.name_en') }}</th>
                                    <th>{{ __('tariffs.trades_count') }}</th>
                                    <th>{{ __('common.status') }}</th>
                                    <th>{{ __('common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($groups as $group)
                                    <tr>
                                        <td>{{ $group->number }}</td>
                                        <td>{{ $group->name }}</td>
                                        <td dir="ltr">{{ $group->name_en ?: '—' }}</td>
                                        <td>
                                            @allows('jawaz-trades', 'view')
                                                <a href="{{ route('jawaz-trades.index', ['group' => $group->id]) }}">{{ $group->trades_count }}</a>
                                            @else
                                                {{ $group->trades_count }}
                                            @endallows
                                        </td>
                                        <td>
                                            <span class="badge {{ $group->status === \App\Enums\RecordStatus::Active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $group->status === \App\Enums\RecordStatus::Active ? __('common.active') : __('common.inactive') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                @allows('jawaz-groups', 'update')
                                                    <a href="{{ route('jawaz-groups.edit', $group) }}" class="btn btn-sm btn-primary">{{ __('common.edit') }}</a>
                                                @endallows
                                                @allows('jawaz-groups', 'delete')
                                                    <form action="{{ route('jawaz-groups.destroy', $group) }}" method="POST" onsubmit="return confirm(@json(__('tariffs.group_delete_confirm')))">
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
                </div>
            </div>
        </div>
    </div>
@endsection
