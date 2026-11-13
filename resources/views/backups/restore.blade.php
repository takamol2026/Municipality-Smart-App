@extends('layouts.main')

@section('title', __('backups.restore_title'))
@section('page-title', __('backups.restore_title'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backups.index') }}">{{ __('backups.title') }}</a></li>
    <li class="breadcrumb-item active">{{ __('backups.restore') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="alert alert-danger">
                <h5 class="alert-heading">{{ __('backups.warning_title') }}</h5>
                <p class="mb-2">{{ __('backups.warning') }}</p>
                <p class="mb-0 fw-semibold">{{ __('backups.amount_notice', ['current' => number_format($current['total_rows']), 'backup' => number_format((int) ($backup['total_rows'] ?? 0))]) }}</p>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $backup['name'] }}</h5>
                </div>
                <div class="card-body">
                    @include('backups.partials.amounts')

                    <form action="{{ route('backups.restore.prepare', $backup['name']) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="reason" class="form-label">{{ __('backups.reason') }} <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" rows="3" class="form-control @error('reason') is-invalid @enderror" placeholder="{{ __('backups.reason_placeholder') }}" required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input @error('confirm_loss') is-invalid @enderror" type="checkbox" name="confirm_loss" id="confirm_loss" value="1" @checked(old('confirm_loss'))>
                            <label class="form-check-label" for="confirm_loss">{{ __('backups.confirm_loss') }}</label>
                            @error('confirm_loss')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger">{{ __('backups.continue') }}</button>
                        <a href="{{ route('backups.index') }}" class="btn btn-light">{{ __('common.cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
