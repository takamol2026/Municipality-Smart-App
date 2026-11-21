@extends('layouts.main')

@section('title', __('organization_charts.list'))
@section('page-title', __('organization_charts.list'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item active">{{ __('organization_charts.title') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('common.search') }}</h5>
                    @allows('organization-charts', 'create')
                    <a href="{{ route('organization-charts.create') }}" class="btn btn-primary">{{ __('organization_charts.create') }}</a>
                    @endallows
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('organization-charts.index') }}" method="GET" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="description" class="form-control" value="{{ request('description') }}" placeholder="{{ __('organization_charts.description') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select">
                                    <option value="">{{ __('common.status') }}</option>
                                    <option value="active" @selected(request('status') === 'active')>{{ __('common.active') }}</option>
                                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('common.inactive') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">{{ __('common.search') }}</button>
                                <a href="{{ route('organization-charts.index') }}" class="btn btn-light">{{ __('common.clear') }}</a>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('organization_charts.image') }}</th>
                                    <th>{{ __('organization_charts.description') }}</th>
                                    <th>{{ __('common.status') }}</th>
                                    <th>{{ __('common.sort_order') }}</th>
                                    <th>{{ __('common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($charts as $chart)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('storage/'.$chart->image) }}" alt="{{ __('organization_charts.title') }}" class="img-thumbnail" style="width: 72px; height: 72px; object-fit: cover;">
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($chart->description, 120) }}</td>
                                        <td>
                                            @if ($chart->status === \App\Enums\RecordStatus::Active)
                                                <span class="badge bg-success-subtle text-success">{{ __('common.active') }}</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger">{{ __('common.inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $chart->sort_order }}</td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                @allows('organization-charts', 'update')
                                                <a href="{{ route('organization-charts.edit', $chart) }}" class="btn btn-sm btn-primary">{{ __('common.edit') }}</a>
                                                @endallows
                                                @allows('organization-charts', 'delete')
                                                <form action="{{ route('organization-charts.destroy', $chart) }}" method="POST" onsubmit="return confirm(@json(__('organization_charts.delete_confirm')))">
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
                                        <td colspan="5" class="text-center text-muted">{{ __('common.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $charts->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
