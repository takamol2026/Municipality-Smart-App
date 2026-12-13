@extends('layouts.main')

@section('title', __('backups.list'))
@section('page-title', __('backups.list'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item active">{{ __('backups.title') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($pending)
                <div class="alert alert-warning">
                    <h5 class="alert-heading">{{ __('backups.pending_title') }}</h5>
                    <p class="mb-2">{{ __('backups.pending_body') }}</p>
                    <p class="mb-2">{{ __('backups.requested_by') }}: {{ $pending['requested_name'] }} — {{ $pending['backup'] }}</p>
                    @allows('backups', 'update')
                    <a href="{{ route('backups.approve') }}" class="btn btn-sm btn-danger">{{ __('backups.review_request') }}</a>
                    @endallows
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('backups.current') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3"><div class="border rounded p-3"><div class="text-muted">{{ __('backups.records') }}</div><div class="fs-4">{{ number_format($current['total_rows']) }}</div></div></div>
                        <div class="col-md-3"><div class="border rounded p-3"><div class="text-muted">{{ __('backups.tables') }}</div><div class="fs-4">{{ number_format($current['table_count']) }}</div></div></div>
                        <div class="col-md-3"><div class="border rounded p-3"><div class="text-muted">{{ __('backups.files') }}</div><div class="fs-4">{{ number_format($current['files_count']) }}</div><div class="text-muted">{{ \App\Services\BackupManager::humanSize($current['files_bytes']) }}</div></div></div>
                        <div class="col-md-3"><div class="border rounded p-3"><div class="text-muted">{{ __('backups.database_size') }}</div><div class="fs-4">{{ \App\Services\BackupManager::humanSize($current['database_bytes']) }}</div></div></div>
                    </div>
                    @allows('backups', 'create')
                    <form action="{{ route('backups.store') }}" method="POST" class="mt-4">
                        @csrf
                        <p class="text-muted">{{ __('backups.create_help') }}</p>
                        <p class="text-muted">{{ __('backups.daily_help') }}</p>
                        <button type="submit" class="btn btn-primary">{{ __('backups.create') }}</button>
                    </form>
                    @endallows
                    <hr>
                    @allows('backups', 'create')
                    <form action="{{ route('backups.upload') }}" method="POST" enctype="multipart/form-data" id="backup-upload-form" data-max-bytes="{{ $uploadMax }}" data-uploading="{{ __('backups.uploading') }}" data-checking="{{ __('backups.checking') }}" data-failed="{{ __('backups.upload_failed') }}" data-too-large="{{ __('backups.file_max') }}">
                        @csrf
                        <label for="file" class="form-label">{{ __('backups.upload') }}</label>
                        <p class="text-muted">{{ __('backups.upload_help') }}</p>
                        <p class="text-muted">{{ __('backups.upload_limit', ['size' => \App\Services\BackupManager::humanSize($uploadMax)]) }}</p>
                        <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".zip,application/zip" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="backup-upload-progress" class="mt-3 d-none">
                            <div class="progress" style="height: 1.25rem;">
                                <div id="backup-upload-bar" class="progress-bar" role="progressbar" style="width: 0%" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">0%</div>
                            </div>
                            <div id="backup-upload-status" class="small text-muted mt-2"></div>
                        </div>
                        <div id="backup-upload-error" class="text-danger small mt-2 d-none"></div>
                        <button type="submit" class="btn btn-danger mt-3" id="backup-upload-button">{{ __('backups.upload') }}</button>
                    </form>
                    @endallows
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('backups.list') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('backups.created_at') }}</th>
                                    <th>{{ __('backups.filename') }}</th>
                                    <th>{{ __('backups.records') }}</th>
                                    <th>{{ __('backups.size') }}</th>
                                    <th>{{ __('backups.created_by') }}</th>
                                    <th>{{ __('common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($backups as $backup)
                                    <tr>
                                        <td>{{ jalali_date($backup['created_at'], 'Y/m/d H:i') }}</td>
                                        <td>{{ $backup['name'] }}</td>
                                        <td>{{ $backup['total_rows'] === null ? __('backups.unknown') : number_format($backup['total_rows']) }}</td>
                                        <td>{{ \App\Services\BackupManager::humanSize($backup['bytes']) }}</td>
                                        <td>{{ $backup['created_by'] ?: '—' }}</td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="{{ route('backups.download', $backup['name']) }}" class="btn btn-sm btn-primary">{{ __('backups.download') }}</a>
                                                @allows('backups', 'update')
                                                <a href="{{ route('backups.restore', $backup['name']) }}" class="btn btn-sm btn-danger">{{ __('backups.restore') }}</a>
                                                @endallows
                                                @allows('backups', 'delete')
                                                <form action="{{ route('backups.destroy', $backup['name']) }}" method="POST" onsubmit="return confirm(@json(__('backups.delete_confirm')))">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light">{{ __('backups.delete') }}</button>
                                                </form>
                                                @endallows
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">{{ __('backups.empty') }}</td>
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

@push('scripts')
    <script>
        document.getElementById('backup-upload-form')?.addEventListener('submit', function (event) {
            event.preventDefault();

            const form = event.currentTarget;
            const input = form.querySelector('input[name="file"]');
            const file = input?.files?.[0];
            const button = document.getElementById('backup-upload-button');
            const progress = document.getElementById('backup-upload-progress');
            const bar = document.getElementById('backup-upload-bar');
            const status = document.getElementById('backup-upload-status');
            const error = document.getElementById('backup-upload-error');
            const maxBytes = Number(form.dataset.maxBytes || 0);

            error.classList.add('d-none');
            error.textContent = '';

            if (!file) {
                return;
            }

            if (maxBytes > 0 && file.size > maxBytes) {
                error.textContent = form.dataset.tooLarge;
                error.classList.remove('d-none');
                return;
            }

            const data = new FormData(form);
            const request = new XMLHttpRequest();
            request.open('POST', form.action);
            request.setRequestHeader('Accept', 'application/json');
            request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            const showProgress = function (percent, label) {
                progress.classList.remove('d-none');
                bar.style.width = percent + '%';
                bar.setAttribute('aria-valuenow', String(percent));
                bar.textContent = percent + '%';
                status.textContent = label;
            };

            button.disabled = true;
            showProgress(0, form.dataset.uploading);

            request.upload.addEventListener('progress', function (uploadEvent) {
                if (!uploadEvent.lengthComputable || uploadEvent.total === 0) {
                    return;
                }

                showProgress(Math.min(99, Math.round((uploadEvent.loaded / uploadEvent.total) * 100)), form.dataset.uploading);
            });

            request.upload.addEventListener('load', function () {
                showProgress(100, form.dataset.checking);
            });

            request.addEventListener('load', function () {
                let body = {};

                try {
                    body = JSON.parse(request.responseText);
                } catch (parseError) {
                    body = {};
                }

                if (request.status >= 200 && request.status < 300 && body.redirect) {
                    window.location = body.redirect;
                    return;
                }

                button.disabled = false;
                error.textContent = body.errors?.file?.[0] || body.message || form.dataset.failed;
                error.classList.remove('d-none');
            });

            request.addEventListener('error', function () {
                button.disabled = false;
                error.textContent = form.dataset.failed;
                error.classList.remove('d-none');
            });

            request.send(data);
        });
    </script>
@endpush
