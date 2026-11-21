@extends('layouts.main')

@section('title', $district->name)
@section('page-title', $district->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('planning-areas.index') }}">{{ __('planning.title') }}</a></li>
    <li class="breadcrumb-item active">{{ $district->name }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <a href="{{ route('planning-areas.index') }}" class="btn btn-light btn-sm">{{ __('planning.back') }}</a>
                <div class="text-muted small">
                    {{ __('planning.district_photo_count') }}: {{ $districtPhotoCount }}
                    <span class="mx-1">·</span>
                    {{ __('planning.passage_count') }}: {{ $passages->count() }}
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card planning-side mb-0">
                        <div class="card-header">
                            <h5 class="card-title mb-0">{{ __('planning.passages') }}</h5>
                        </div>
                        <div class="card-body">
                            @allows('planning-areas', 'create')
                            <form action="{{ route('planning-areas.passages.store', $district) }}" method="POST" class="d-flex gap-2 mb-3">
                                @csrf
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="{{ __('planning.passage_name_placeholder') }}" aria-label="{{ __('planning.passage_name') }}" required>
                                <button type="submit" class="btn btn-primary text-nowrap">{{ __('planning.add_passage') }}</button>
                            </form>
                            @error('name')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror
                            @endallows

                            <input type="search" id="passage-search" class="form-control mb-2" placeholder="{{ __('planning.search_passages') }}" autocomplete="off">

                            <div class="list-group planning-list" id="passage-list">
                                <a href="{{ route('planning-areas.show', $district) }}" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-2 {{ $selected ? '' : 'active' }}" data-passage-fixed>
                                    <span class="text-truncate">{{ __('planning.subject_district') }}</span>
                                    <span class="badge {{ $selected ? 'bg-primary-subtle text-primary' : 'bg-light text-dark' }}">{{ $districtPhotoCount }}</span>
                                </a>
                                @foreach ($passages as $passage)
                                    <a href="{{ route('planning-areas.show', ['district' => $district, 'passage' => $passage->id]) }}"
                                       class="list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-2 {{ $selected?->id === $passage->id ? 'active' : '' }}"
                                       data-passage-name="{{ $passage->name }}">
                                        <span class="text-truncate">{{ $passage->name }}</span>
                                        <span class="badge {{ $selected?->id === $passage->id ? 'bg-light text-dark' : 'bg-primary-subtle text-primary' }}">{{ $passage->photos_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                            <p class="text-muted small mb-0 mt-2 d-none" id="passage-search-empty">{{ __('planning.no_passage_match') }}</p>
                            @if ($passages->isEmpty())
                                <p class="text-muted small mb-0 mt-2">{{ __('planning.no_passages') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card mb-0">
                        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="card-title mb-1">{{ $selected ? $selected->name : __('planning.district_photos') }}</h5>
                                <div class="text-muted small">
                                    {{ __('planning.photo_belongs') }}
                                    {{ $selected ? __('planning.subject_passage') : __('planning.subject_district') }}
                                </div>
                            </div>
                            @if ($selected)
                                <div class="d-flex flex-wrap gap-2">
                                    @allows('planning-areas', 'delete')
                                    <form action="{{ route('planning-areas.passages.destroy', [$district, $selected]) }}" method="POST" onsubmit="return confirm(@json(__('planning.delete_passage_confirm')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">{{ __('common.delete') }}</button>
                                    </form>
                                    @endallows
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            @if ($selected)
                                @allows('planning-areas', 'update')
                                <form action="{{ route('planning-areas.passages.update', [$district, $selected]) }}" method="POST" class="d-flex flex-wrap gap-2 mb-3">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $selected->name }}" class="form-control" required maxlength="255" aria-label="{{ __('planning.passage_name') }}">
                                    <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                                </form>
                                @endallows
                            @endif

                            @allows('planning-areas', 'create')
                            <form action="{{ route('planning-areas.photos.store', $district) }}" method="POST" enctype="multipart/form-data" class="border rounded p-3 mb-3">
                                @csrf
                                <input type="hidden" name="subject" value="{{ $selected ? 'passage' : 'district' }}">
                                @if ($selected)
                                    <input type="hidden" name="planning_passage_id" value="{{ $selected->id }}">
                                @endif
                                <label for="photo" class="form-label">{{ __('planning.photo') }}</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/jpeg,image/png,image/gif,image/webp,image/bmp,.jpg,.jpeg,.png,.gif,.webp,.bmp" required>
                                    <button type="submit" class="btn btn-primary text-nowrap">{{ __('planning.upload') }}</button>
                                </div>
                                <div class="form-text">{{ __('planning.size_hint') }}</div>
                                @error('photo')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                @error('subject')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                @error('planning_passage_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </form>
                            @endallows

                            @include('planning-areas.partials.photos', ['photos' => $photos])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .planning-side {
            position: sticky;
            top: 88px;
        }

        .planning-list {
            max-height: calc(100vh - 400px);
            min-height: 220px;
            overflow: auto;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const search = document.getElementById('passage-search');
            const list = document.getElementById('passage-list');
            const empty = document.getElementById('passage-search-empty');
            const active = list ? list.querySelector('.active') : null;

            if (active) {
                active.scrollIntoView({ block: 'nearest' });
            }

            if (!search || !list) {
                return;
            }

            search.addEventListener('input', function () {
                const query = search.value.trim().toLowerCase();
                let visible = 0;

                list.querySelectorAll('[data-passage-name]').forEach(function (item) {
                    const matches = item.dataset.passageName.toLowerCase().includes(query);
                    item.classList.toggle('d-none', !matches);
                    if (matches) {
                        visible += 1;
                    }
                });

                if (empty) {
                    empty.classList.toggle('d-none', query === '' || visible > 0);
                }
            });
        });
    </script>
@endpush
