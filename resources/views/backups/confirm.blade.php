@extends('layouts.main')

@section('title', __('backups.confirm_title'))
@section('page-title', __('backups.confirm_title'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backups.index') }}">{{ __('backups.title') }}</a></li>
    <li class="breadcrumb-item active">{{ __('backups.confirm_title') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="alert alert-danger">
                <h5 class="alert-heading">{{ __('backups.confirm_title') }}</h5>
                <p class="mb-2">{{ __('backups.confirm_warning') }}</p>
                <p class="mb-2">{{ __('backups.warning') }}</p>
                <p class="mb-0 fw-semibold">{{ __('backups.amount_notice', ['current' => number_format($current['total_rows']), 'backup' => number_format((int) ($backup['total_rows'] ?? 0))]) }}</p>
            </div>

            <div class="alert alert-warning">{{ __('backups.safety') }}</div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $backup['name'] }}</h5>
                </div>
                <div class="card-body">
                    @include('backups.partials.amounts')

                    <div class="mb-4">
                        <div class="fw-semibold">{{ __('backups.your_reason') }}</div>
                        <p class="mb-0">{{ $reason }}</p>
                    </div>

                    <form action="{{ route('backups.restore.store', $backup['name']) }}" method="POST">
                        @csrf
                        <div class="form-check mb-3">
                            <input class="form-check-input @error('confirm_again') is-invalid @enderror" type="checkbox" name="confirm_again" id="confirm_again" value="1">
                            <label class="form-check-label" for="confirm_again">{{ __('backups.confirm_again') }}</label>
                            @error('confirm_again')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="confirmation" class="form-label">{{ __('backups.type_word', ['word' => __('backups.confirm_word')]) }}</label>
                            <input type="text" name="confirmation" id="confirmation" class="form-control @error('confirmation') is-invalid @enderror" autocomplete="off" required>
                            @error('confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('backups.password') }}</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <p class="text-muted">{{ __('backups.same_account') }}</p>
                        <button type="submit" class="btn btn-danger">{{ __('backups.final') }}</button>
                        <a href="{{ route('backups.restore', $backup['name']) }}" class="btn btn-light">{{ __('common.cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
