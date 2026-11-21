@extends('layouts.main')

@section('title', __('participations.list'))
@section('page-title', __('participations.list'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item active">{{ __('participations.title') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('common.search') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('participations.index') }}" method="GET">
                        <div class="row">
                            <div class="col-lg-2"></div>
                            <div class="col-lg-8">
                                <div class="row mb-3">
                                    <div class="col-lg-2">
                                        <label for="name" class="form-label">{{ __('participations.title_label') }}</label>
                                    </div>
                                    <div class="col-lg-10">
                                        <input type="text" name="name" id="name" class="form-control" value="{{ request('name') }}" placeholder="{{ __('participations.title_placeholder') }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-lg-2">
                                        <label class="form-label">{{ __('participations.status') }}</label>
                                    </div>
                                    <div class="col-lg-10">
                                        @foreach (\App\Enums\ParticipationStatus::cases() as $status)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="status" id="status_{{ $status->value }}" value="{{ $status->value }}" @checked(request('status') === $status->value)>
                                                <label class="form-check-label" for="status_{{ $status->value }}">{{ $status->label() }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-10">
                                        <div class="text-start">
                                            <button type="submit" class="btn btn-primary">{{ __('common.search') }}</button>
                                            <a href="{{ route('participations.index') }}" class="btn btn-light">{{ __('common.clear') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2"></div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('participations.title') }}</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('participations.title_label') }}</th>
                                    <th>{{ __('participations.full_name') }}</th>
                                    <th>{{ __('participations.phone') }}</th>
                                    <th>{{ __('participations.district') }}</th>
                                    <th>{{ __('participations.latitude') }}</th>
                                    <th>{{ __('participations.longitude') }}</th>
                                    <th>{{ __('participations.image') }}</th>
                                    <th>{{ __('participations.description') }}</th>
                                    <th>{{ __('participations.status') }}</th>
                                    <th>{{ __('common.created_at') }}</th>
                                    <th>{{ __('common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($participations as $participation)
                                    <tr>
                                        <td>{{ $participations->firstItem() + $loop->index }}</td>
                                        <td>{{ $participation->title }}</td>
                                        <td>{{ $participation->full_name ?: '—' }}</td>
                                        <td>{{ $participation->phone ?: '—' }}</td>
                                        <td>{{ $participation->district?->name ?: '—' }}</td>
                                        <td>{{ $participation->latitude ?: '—' }}</td>
                                        <td>{{ $participation->longitude ?: '—' }}</td>
                                        <td>
                                            @if ($participation->image)
                                                <img src="{{ asset('storage/'.$participation->image) }}" alt="{{ $participation->title }}" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover;">
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($participation->description, 80) }}</td>
                                        <td>
                                            @switch($participation->status)
                                                @case(\App\Enums\ParticipationStatus::Pending)
                                                    <span class="badge bg-warning-subtle text-warning">{{ $participation->status->label() }}</span>
                                                    @break
                                                @case(\App\Enums\ParticipationStatus::Reviewing)
                                                    <span class="badge bg-info-subtle text-info">{{ $participation->status->label() }}</span>
                                                    @break
                                                @case(\App\Enums\ParticipationStatus::Resolved)
                                                    <span class="badge bg-success-subtle text-success">{{ $participation->status->label() }}</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-danger-subtle text-danger">{{ $participation->status->label() }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ jalali_date($participation->created_at) }}</td>
                                        <td class="text-nowrap">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <button type="button" class="btn btn-sm btn-info btn-icon" data-bs-toggle="modal" data-bs-target="#participationModal{{ $participation->id }}" title="{{ __('common.show') }}" aria-label="{{ __('common.show') }}">
                                                    <i class="ri-eye-line"></i>
                                                </button>
                                                @allows('participations', 'update')
                                                <button type="button" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#participationStatusModal{{ $participation->id }}" title="{{ __('participations.change_status') }}" aria-label="{{ __('participations.change_status') }}">
                                                    <i class="ri-exchange-line"></i>
                                                </button>
                                                @endallows
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center text-muted py-4">{{ __('common.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($participations->hasPages())
                        <div class="mt-3">
                            {{ $participations->links() }}
                        </div>
                    @endif

                    @foreach ($participations as $participation)
                        <div class="modal fade" id="participationModal{{ $participation->id }}" tabindex="-1" aria-labelledby="participationModalLabel{{ $participation->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="participationModalLabel{{ $participation->id }}">{{ __('common.details') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.close') }}"></button>
                                    </div>
                                    <div class="modal-body">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-3">{{ __('participations.title_label') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->title }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.description') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->description }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.full_name') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->full_name ?: '—' }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.phone') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->phone ?: '—' }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.district') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->district?->name ?: '—' }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.latitude') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->latitude ?: '—' }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.longitude') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->longitude ?: '—' }}</dd>

                                            <dt class="col-sm-3">{{ __('participations.image') }}</dt>
                                            <dd class="col-sm-9">
                                                @if ($participation->image)
                                                    <div class="d-flex flex-column align-items-start gap-2">
                                                        <img src="{{ asset('storage/'.$participation->image) }}" alt="{{ $participation->title }}" class="img-thumbnail" style="max-height: 160px;">
                                                        <a href="{{ route('participations.image', $participation) }}" class="btn btn-sm btn-primary">{{ __('common.download_image') }}</a>
                                                    </div>
                                                @else
                                                    —
                                                @endif
                                            </dd>

                                            <dt class="col-sm-3">{{ __('participations.status') }}</dt>
                                            <dd class="col-sm-9">{{ $participation->status->label() }}</dd>

                                            <dt class="col-sm-3">{{ __('common.created_at') }}</dt>
                                            <dd class="col-sm-9">{{ jalali_date($participation->created_at, 'Y/m/d H:i') }}</dd>
                                        </dl>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('common.close') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="participationStatusModal{{ $participation->id }}" tabindex="-1" aria-labelledby="participationStatusModalLabel{{ $participation->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('participations.update', $participation) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="participationStatusModalLabel{{ $participation->id }}">{{ __('participations.change_status') }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.close') }}"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-3">{{ $participation->title }}</p>
                                            @foreach (\App\Enums\ParticipationStatus::cases() as $status)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="status" id="participation_{{ $participation->id }}_status_{{ $status->value }}" value="{{ $status->value }}" @checked($participation->status->value === $status->value) required>
                                                    <label class="form-check-label" for="participation_{{ $participation->id }}_status_{{ $status->value }}">{{ $status->label() }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
