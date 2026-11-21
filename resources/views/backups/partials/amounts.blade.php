<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="border rounded p-3 h-100">
            <h6 class="mb-3">{{ __('backups.current_data') }}</h6>
            <div>{{ number_format($current['total_rows']) }} {{ __('backups.records') }}</div>
            <div>{{ number_format($current['table_count']) }} {{ __('backups.tables') }}</div>
            <div>{{ number_format($current['files_count']) }} {{ __('backups.files') }} · {{ \App\Services\BackupManager::humanSize($current['files_bytes']) }}</div>
            <div>{{ __('backups.database_size') }}: {{ \App\Services\BackupManager::humanSize($current['database_bytes']) }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="border rounded p-3 h-100">
            <h6 class="mb-3">{{ __('backups.backup_data') }}</h6>
            <div>{{ number_format((int) ($backup['total_rows'] ?? 0)) }} {{ __('backups.records') }}</div>
            <div>{{ number_format((int) ($backup['table_count'] ?? 0)) }} {{ __('backups.tables') }}</div>
            <div>{{ number_format((int) ($backup['files_count'] ?? 0)) }} {{ __('backups.files') }} · {{ \App\Services\BackupManager::humanSize((int) ($backup['files_bytes'] ?? 0)) }}</div>
            <div>{{ __('backups.database_size') }}: {{ \App\Services\BackupManager::humanSize((int) ($backup['database_bytes'] ?? 0)) }}</div>
            <div class="text-muted mt-2">{{ jalali_date($backup['created_at'] ?? null, 'Y/m/d H:i') }}</div>
        </div>
    </div>
</div>

<div class="table-responsive mb-4" style="max-height: 280px;">
    <table class="table table-sm align-middle mb-0">
        <thead>
            <tr>
                <th>{{ __('backups.table') }}</th>
                <th>{{ __('backups.current_data') }}</th>
                <th>{{ __('backups.backup_data') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($comparison as $row)
                <tr>
                    <td>{{ $row['table'] }}</td>
                    <td>{{ $row['current'] === null ? __('backups.no_count') : number_format($row['current']) }}</td>
                    <td>{{ $row['backup'] === null ? __('backups.no_count') : number_format($row['backup']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
