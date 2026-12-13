<?php

namespace App\Services;

use App\Enums\AuditAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupManager
{
    /**
     * @var list<string>
     */
    private array $excluded = [
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
    ];

    public function directory(): string
    {
        $directory = storage_path('app/backups');

        if (! is_dir($directory)) {
            File::ensureDirectoryExists($directory);
        }

        return $directory;
    }

    /**
     * @return array{tables: array<string, int>, table_count: int, total_rows: int, database_bytes: int, files_count: int, files_bytes: int}
     */
    public function stats(): array
    {
        $database = (string) config('database.connections.'.config('database.default').'.database');
        $rows = DB::select(
            'SELECT TABLE_NAME AS name, TABLE_TYPE AS type, DATA_LENGTH AS data_length, INDEX_LENGTH AS index_length
             FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = ?',
            [$database]
        );

        $tables = [];
        $bytes = 0;

        foreach ($rows as $row) {
            $name = (string) $row->name;

            if ($row->type !== 'BASE TABLE' || in_array($name, $this->excluded, true)) {
                continue;
            }

            $tables[$name] = (int) DB::table($name)->count();
            $bytes += (int) $row->data_length + (int) $row->index_length;
        }

        ksort($tables);
        $files = $this->publicFiles();

        return [
            'tables' => $tables,
            'table_count' => count($tables),
            'total_rows' => array_sum($tables),
            'database_bytes' => $bytes,
            'files_count' => $files['count'],
            'files_bytes' => $files['bytes'],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function list(): array
    {
        $files = File::glob($this->directory().DIRECTORY_SEPARATOR.'*.zip') ?: [];
        $backups = [];

        foreach ($files as $path) {
            $name = basename($path);

            if (! $this->validName($name)) {
                continue;
            }

            $manifest = $this->manifest($path);
            $backups[] = [
                'name' => $name,
                'bytes' => (int) filesize($path),
                'created_at' => $this->kabulClock($manifest['created_at'] ?? date('Y-m-d H:i:s', (int) filemtime($path))),
                'created_by' => $manifest['created_by'] ?? null,
                'total_rows' => $manifest['total_rows'] ?? null,
                'table_count' => $manifest['table_count'] ?? null,
                'files_count' => $manifest['files_count'] ?? null,
                'files_bytes' => $manifest['files_bytes'] ?? null,
                'database_bytes' => $manifest['database_bytes'] ?? null,
                'tables' => $manifest['tables'] ?? [],
            ];
        }

        usort($backups, fn (array $left, array $right) => strcmp((string) $right['created_at'], (string) $left['created_at']));

        return $backups;
    }

    /**
     * @return array<string, mixed>
     */
    public function find(string $name): array
    {
        $path = $this->path($name);
        $manifest = $this->manifest($path);

        if ($manifest === []) {
            throw new RuntimeException(__('backups.invalid'));
        }

        $manifest['created_at'] = $this->kabulClock($manifest['created_at'] ?? null);

        return array_merge($manifest, [
            'name' => $name,
            'bytes' => (int) filesize($path),
        ]);
    }

    public function createDaily(): ?string
    {
        $lock = fopen($this->directory().DIRECTORY_SEPARATOR.'.daily.lock', 'c+');

        if ($lock === false || ! flock($lock, LOCK_EX | LOCK_NB)) {
            if (is_resource($lock)) {
                fclose($lock);
            }

            return null;
        }

        try {
            $moment = now()->timezone('Asia/Kabul');

            if ($this->dailyExists($moment->format('Ymd'))) {
                return null;
            }

            return $this->create('daily', $moment);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public function create(string $prefix = 'backup', ?\DateTimeInterface $namedAt = null): string
    {
        $stats = $this->stats();
        $name = $this->filename($prefix, $namedAt);
        $sql = $this->temporary('sql');
        $zipPath = $this->directory().DIRECTORY_SEPARATOR.$name;

        try {
            $this->dump($sql);
            $manifest = [
                'created_at' => now()->format('Y-m-d H:i:s'),
                'created_by' => $this->actor(),
                'database' => (string) config('database.connections.'.config('database.default').'.database'),
                'tables' => $stats['tables'],
                'table_count' => $stats['table_count'],
                'total_rows' => $stats['total_rows'],
                'database_bytes' => $stats['database_bytes'],
                'files_count' => $stats['files_count'],
                'files_bytes' => $stats['files_bytes'],
            ];

            $zip = $this->openZip($zipPath, ZipArchive::CREATE);
            $zip->addFile($sql, 'database.sql');
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '{}');
            $this->addPublicFiles($zip);
            $zip->close();
        } catch (\Throwable $exception) {
            File::delete($zipPath);

            throw new RuntimeException(__('backups.backup_failed'), 0, $exception);
        } finally {
            File::delete($sql);
        }

        $this->activity('backup', $name, null, $stats);

        return $name;
    }

    public function restore(string $name, string $reason): string
    {
        $path = $this->path($name);
        $this->find($name);
        $safety = $this->create('pre-restore');
        $sql = $this->temporary('sql');
        $files = $this->temporaryDirectory();

        try {
            $this->extract($path, $sql, $files);
            $this->import($sql);
            $this->replacePublicFiles($files);
            DB::reconnect();
        } catch (\Throwable $exception) {
            try {
                $this->extract($this->path($safety), $sql, $files);
                $this->import($sql);
                $this->replacePublicFiles($files);
                DB::reconnect();
            } catch (\Throwable) {
                // The safety copy remains on disk for a manual restore.
            }

            throw new RuntimeException(__('backups.restore_failed'), 0, $exception);
        } finally {
            File::delete($sql);
            File::deleteDirectory($files);
        }

        $this->activity('restore', $name, $reason, $this->stats());

        return $safety;
    }

    public function storeUpload(\Illuminate\Http\UploadedFile $file): string
    {
        $name = $this->filename('upload', now()->timezone('Asia/Kabul'));
        $file->move($this->directory(), $name);
        $path = $this->directory().DIRECTORY_SEPARATOR.$name;
        $zip = new ZipArchive();
        $opened = $zip->open($path, ZipArchive::RDONLY);

        if ($opened !== true) {
            $opened = $zip->open($path);
        }
        $valid = $opened === true
            && $zip->locateName('database.sql') !== false
            && $zip->locateName('manifest.json') !== false;

        if ($opened === true) {
            $zip->close();
        }

        if (! $valid) {
            File::delete($path);

            throw new RuntimeException(__('backups.invalid'));
        }

        return $name;
    }

    public function uploadCeilingBytes(): int
    {
        $upload = $this->iniBytes((string) ini_get('upload_max_filesize'));
        $post = $this->iniBytes((string) ini_get('post_max_size'));

        return max(0, min($upload, $post));
    }

    public function uploadLimitBytes(): int
    {
        return max(0, $this->uploadCeilingBytes() - 1024);
    }

    public function delete(string $name): void
    {
        File::delete($this->path($name));
    }

    /**
     * @param  array{backup: string, reason: string, requested_by: int, requested_name: string, requested_at: string, expires_at: int}  $pending
     */
    public function savePending(array $pending): void
    {
        File::put($this->pendingPath(), json_encode($pending, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '{}');
    }

    /**
     * @return array{backup: string, reason: string, requested_by: int, requested_name: string, requested_at: string, expires_at: int}|null
     */
    public function pending(): ?array
    {
        $path = $this->pendingPath();

        if (! is_file($path)) {
            return null;
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        if (! is_array($decoded) || ! isset($decoded['backup'], $decoded['reason'], $decoded['requested_by'], $decoded['expires_at'])) {
            File::delete($path);

            return null;
        }

        if ((int) $decoded['expires_at'] < now()->getTimestamp() || ! $this->validName((string) $decoded['backup']) || ! is_file($this->directory().DIRECTORY_SEPARATOR.$decoded['backup'])) {
            File::delete($path);

            return null;
        }

        return $decoded;
    }

    public function clearPending(): void
    {
        File::delete($this->pendingPath());
    }

    private function pendingPath(): string
    {
        return $this->directory().DIRECTORY_SEPARATOR.'pending-restore.json';
    }

    public function path(string $name): string
    {
        if (! $this->validName($name)) {
            abort(404);
        }

        $path = $this->directory().DIRECTORY_SEPARATOR.$name;

        if (! is_file($path)) {
            abort(404);
        }

        return $path;
    }

    public static function humanSize(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1).' KB';
        }

        if ($bytes < 1073741824) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        $gigabytes = $bytes / 1073741824;
        $decimals = abs($gigabytes - round($gigabytes)) < 0.05 ? 0 : 1;

        return number_format($gigabytes, $decimals).' GB';
    }

    /**
     * @param  array<string, mixed>  $current
     * @param  array<string, mixed>  $backup
     * @return list<array{table: string, current: ?int, backup: ?int}>
     */
    public function comparison(array $current, array $backup): array
    {
        $names = collect(array_keys($current['tables'] ?? []))
            ->merge(array_keys($backup['tables'] ?? []))
            ->unique()
            ->sort()
            ->values();

        return $names->map(fn (string $table) => [
            'table' => $table,
            'current' => array_key_exists($table, $current['tables'] ?? []) ? (int) $current['tables'][$table] : null,
            'backup' => array_key_exists($table, $backup['tables'] ?? []) ? (int) $backup['tables'][$table] : null,
        ])->all();
    }

    private function dump(string $target): void
    {
        try {
            $binary = $this->binary('mysqldump');

            if ($binary !== null && $this->dumpWithClient($binary, $target) && is_file($target) && filesize($target) > 0) {
                $this->stripDefiner($target);

                return;
            }
        } catch (\Throwable) {
            // The PHP writer below is used when the MySQL client is unavailable.
        }

        $this->dumpWithPhp($target);
    }

    private function dumpWithClient(string $binary, string $target): bool
    {
        $config = $this->clientConfig();
        $command = array_merge([$binary, '--defaults-extra-file='.$config, '--single-transaction', '--skip-lock-tables', '--no-tablespaces', '--default-character-set=utf8mb4', '--skip-routines', '--skip-triggers', '--add-drop-table', '--result-file='.$target], $this->ignoreTables(), [$this->databaseName()]);

        try {
            if ($this->run($command)) {
                return true;
            }

            return $this->run(array_values(array_filter(
                $command,
                fn (string $part) => $part !== '--no-tablespaces'
            )));
        } finally {
            File::delete($config);
        }
    }

    private function dumpWithPhp(string $target): void
    {
        $handle = fopen($target, 'wb');

        if ($handle === false) {
            throw new RuntimeException(__('backups.backup_failed'));
        }

        fwrite($handle, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n");

        $views = $this->viewNames();

        foreach ($views as $view) {
            fwrite($handle, 'DROP VIEW IF EXISTS `'.$this->identifier($view)."`;\n");
        }

        foreach (array_keys($this->stats()['tables']) as $table) {
            fwrite($handle, 'DROP TABLE IF EXISTS `'.$this->identifier($table)."`;\n");
            $create = DB::select('SHOW CREATE TABLE `'.$this->identifier($table).'`');
            $statement = (string) ($create[0]->{'Create Table'} ?? '');
            fwrite($handle, $statement.";\n");
            $this->writeRows($handle, $table);
        }

        foreach ($views as $view) {
            $create = DB::select('SHOW CREATE VIEW `'.$this->identifier($view).'`');
            $statement = $this->withoutDefiner((string) ($create[0]->{'Create View'} ?? ''));
            fwrite($handle, 'DROP VIEW IF EXISTS `'.$this->identifier($view)."`;\n".$statement.";\n");
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);
    }

    /**
     * @param  resource  $handle
     */
    private function writeRows($handle, string $table): void
    {
        $pdo = DB::getPdo();
        $offset = 0;
        $ordered = Schema::hasColumn($table, 'id');
        $lastId = null;

        do {
            $query = DB::table($table);

            if ($ordered) {
                // "id > last" instead of OFFSET: stays fast with millions of
                // rows (OFFSET re-reads every earlier row on each page).
                $query->orderBy('id');
                if ($lastId !== null) {
                    $query->where('id', '>', $lastId);
                }
                $rows = $query->limit(500)->get();
                $lastId = $rows->last()?->id ?? $lastId;
            } else {
                $rows = $query->offset($offset)->limit(500)->get();
                $offset += 500;
            }

            foreach ($rows as $row) {
                $values = [];

                foreach ((array) $row as $value) {
                    $values[] = $value === null ? 'NULL' : $pdo->quote((string) $value);
                }

                fwrite($handle, 'INSERT INTO `'.$this->identifier($table).'` VALUES ('.implode(', ', $values).");\n");
            }
        } while ($rows->count() === 500);
    }

    private function import(string $sql): void
    {
        $binary = $this->binary('mysql');
        $config = $binary === null ? null : $this->clientConfig();

        try {
            if ($binary !== null && $config !== null) {
                $handle = fopen($sql, 'rb');

                if ($handle !== false) {
                    $process = new Process([$binary, '--defaults-extra-file='.$config, '--default-character-set=utf8mb4', '--binary-mode', $this->databaseName()]);
                    $process->setTimeout(600);
                    $process->setInput($handle);
                    $process->run();
                    fclose($handle);

                    if ($process->isSuccessful()) {
                        return;
                    }
                }
            }
        } finally {
            if ($config !== null) {
                File::delete($config);
            }
        }

        DB::unprepared('SET NAMES utf8mb4');
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($this->statements($sql) as $statement) {
            DB::unprepared($statement);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * @return list<string>
     */
    private function statements(string $sql): array
    {
        $contents = (string) file_get_contents($sql);
        $buffer = '';
        $statements = [];
        $quote = null;
        $length = strlen($contents);

        for ($index = 0; $index < $length; $index++) {
            $character = $contents[$index];

            if ($quote !== null) {
                $buffer .= $character;

                if ($character === '\\' && $index + 1 < $length) {
                    $buffer .= $contents[++$index];

                    continue;
                }

                if ($character === $quote) {
                    $quote = null;
                }

                continue;
            }

            if ($character === "'" || $character === '"') {
                $quote = $character;
                $buffer .= $character;

                continue;
            }

            if ($character === ';') {
                $statement = $this->withoutComments(trim($buffer));

                if ($statement !== '') {
                    $statements[] = $statement;
                }

                $buffer = '';

                continue;
            }

            $buffer .= $character;
        }

        return $statements;
    }

    private function extract(string $zipPath, string $sql, string $files): void
    {
        $zip = $this->openZip($zipPath, ZipArchive::RDONLY);
        $stream = $zip->getStream('database.sql');

        if ($stream === false) {
            $zip->close();

            throw new RuntimeException(__('backups.invalid'));
        }

        $target = fopen($sql, 'wb');
        stream_copy_to_stream($stream, $target);
        fclose($stream);
        fclose($target);
        $this->stripDefiner($sql);

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $entry = (string) $zip->getNameIndex($index);

            if (! str_starts_with($entry, 'files/') || str_contains($entry, '..')) {
                continue;
            }

            $relative = substr($entry, strlen('files/'));

            if ($relative === '' || str_ends_with($entry, '/')) {
                continue;
            }

            $destination = $files.DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);
            File::ensureDirectoryExists(dirname($destination));
            $contents = $zip->getFromIndex($index);

            if ($contents === false) {
                continue;
            }

            File::put($destination, $contents);
        }

        $zip->close();
    }

    private function replacePublicFiles(string $source): void
    {
        $public = storage_path('app/public');
        File::ensureDirectoryExists($public);

        foreach (File::directories($public) as $directory) {
            File::deleteDirectory($directory);
        }

        foreach (File::files($public) as $file) {
            if ($file->getFilename() !== '.gitignore') {
                File::delete($file->getPathname());
            }
        }

        if (File::isDirectory($source)) {
            File::copyDirectory($source, $public);
        }
    }

    private function addPublicFiles(ZipArchive $zip): void
    {
        $root = storage_path('app/public');

        if (! is_dir($root)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile() || $file->getFilename() === '.gitignore') {
                continue;
            }

            $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($root))), '/');
            $zip->addFile($file->getPathname(), 'files/'.$relative);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function manifest(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            return [];
        }

        $contents = $zip->getFromName('manifest.json');
        $zip->close();

        if (! is_string($contents)) {
            return [];
        }

        $decoded = json_decode($contents, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function openZip(string $path, int $flags): ZipArchive
    {
        $zip = new ZipArchive;
        $opened = $zip->open($path, $flags);

        if ($opened !== true) {
            throw new RuntimeException(__('backups.invalid'));
        }

        return $zip;
    }

    /**
     * @param  array<string, mixed>  $stats
     */
    private function activity(string $action, string $name, ?string $reason, array $stats): void
    {
        $line = json_encode([
            'at' => now()->format('Y-m-d H:i:s'),
            'action' => $action,
            'file' => $name,
            'reason' => $reason,
            'user' => $this->actor(),
            'total_rows' => $stats['total_rows'] ?? null,
        ], JSON_UNESCAPED_UNICODE);

        if (is_string($line)) {
            File::append($this->directory().DIRECTORY_SEPARATOR.'activity.jsonl', $line.PHP_EOL);
        }

        AuditLogger::event(
            $action === 'restore' ? AuditAction::Restore : AuditAction::Backup,
            $name,
            array_filter([
                'file' => $name,
                'reason' => $reason,
                'records' => $stats['total_rows'] ?? null,
            ], fn ($value) => $value !== null),
        );
    }

    /**
     * @return list<string>
     */
    private function viewNames(): array
    {
        $database = $this->databaseName();
        $rows = DB::select(
            'SELECT TABLE_NAME AS name FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = ?',
            [$database, 'VIEW']
        );

        return array_map(fn ($row) => (string) $row->name, $rows);
    }

    /**
     * @return list<string>
     */
    private function ignoreTables(): array
    {
        $arguments = [];

        foreach ($this->excluded as $table) {
            $arguments[] = '--ignore-table='.$this->databaseName().'.'.$table;
        }

        return $arguments;
    }

    /**
     * @param  list<string>  $command
     */
    private function run(array $command): bool
    {
        $process = new Process($command);
        $process->setTimeout(600);
        $process->run();

        return $process->isSuccessful();
    }

    private function clientConfig(): string
    {
        $connection = config('database.connections.'.config('database.default'));
        $path = $this->temporary('cnf');
        $password = str_replace(['\\', '"'], ['\\\\', '\\"'], (string) ($connection['password'] ?? ''));
        $contents = "[client]\nuser=\"{$connection['username']}\"\npassword=\"{$password}\"\nhost=\"{$connection['host']}\"\nport=\"{$connection['port']}\"\n";
        File::put($path, $contents);

        return $path;
    }

    private function binary(string $name): ?string
    {
        $candidates = [$name];

        if (PHP_OS_FAMILY === 'Windows') {
            $candidates[] = 'C:\\xampp\\mysql\\bin\\'.$name.'.exe';
        } else {
            $candidates[] = '/usr/bin/'.$name;
            $candidates[] = '/usr/local/bin/'.$name;
        }

        foreach ($candidates as $candidate) {
            if ($candidate !== $name && is_file($candidate)) {
                return $candidate;
            }
        }

        return $name;
    }

    private function stripDefiner(string $path): void
    {
        $contents = (string) file_get_contents($path);
        File::put($path, $this->withoutDefiner($contents));
    }

    private function withoutComments(string $statement): string
    {
        if (preg_match('/^(INSERT|UPDATE|DELETE|REPLACE|CREATE|DROP|ALTER|SET)\b/i', $statement) === 1) {
            return $statement;
        }

        $lines = preg_split("/\r\n|\n|\r/", $statement) ?: [];
        $kept = [];

        foreach ($lines as $line) {
            $trimmed = ltrim($line);

            if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*') || str_starts_with($trimmed, '*/') || str_starts_with($trimmed, '*')) {
                continue;
            }

            $kept[] = $line;
        }

        return trim(implode("\n", $kept));
    }

    private function withoutDefiner(string $sql): string
    {
        return (string) preg_replace('/DEFINER=`[^`]*`@`[^`]*`\s*/', '', $sql);
    }

    /**
     * @return array{count: int, bytes: int}
     */
    private function publicFiles(): array
    {
        $root = storage_path('app/public');
        $count = 0;
        $bytes = 0;

        if (! is_dir($root)) {
            return ['count' => 0, 'bytes' => 0];
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getFilename() !== '.gitignore') {
                $count++;
                $bytes += (int) $file->getSize();
            }
        }

        return ['count' => $count, 'bytes' => $bytes];
    }

    private function dailyExists(string $day): bool
    {
        $matches = File::glob($this->directory().DIRECTORY_SEPARATOR.'daily-'.$day.'-*.zip') ?: [];

        foreach ($matches as $path) {
            if ($this->validName(basename($path))) {
                return true;
            }
        }

        return false;
    }

    private function filename(string $prefix, ?\DateTimeInterface $namedAt = null): string
    {
        $moment = \Illuminate\Support\Carbon::parse($namedAt ?? now())->timezone('Asia/Kabul');
        $base = $prefix.'-'.$moment->format('Ymd-His');
        $name = $base.'.zip';
        $suffix = 2;

        while (is_file($this->directory().DIRECTORY_SEPARATOR.$name)) {
            $name = $base.'-'.$suffix.'.zip';
            $suffix++;
        }

        return $name;
    }

    private function kabulClock(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return \Illuminate\Support\Carbon::parse($value)->timezone('Asia/Kabul')->format('Y-m-d H:i:s');
    }

    private function validName(string $name): bool
    {
        return preg_match('/^(backup|daily|upload|pre-restore)-\d{8}-\d{6}(?:-\d+)?\.zip$/', $name) === 1;
    }

    private function iniBytes(string $value): int
    {
        $value = trim($value);
        $unit = strtolower(substr($value, -1));
        $number = (float) $value;

        $bytes = match ($unit) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };

        return (int) $bytes;
    }

    private function databaseName(): string
    {
        return (string) config('database.connections.'.config('database.default').'.database');
    }

    private function identifier(string $name): string
    {
        return str_replace('`', '``', $name);
    }

    private function actor(): string
    {
        $user = auth()->user();

        if ($user === null) {
            return __('backups.automatic');
        }

        $name = trim(($user->name ?? '').' '.($user->last_name ?? ''));

        return $name !== '' ? $name : (string) ($user->username ?? __('backups.unknown'));
    }

    private function temporary(string $extension): string
    {
        return $this->directory().DIRECTORY_SEPARATOR.'tmp-'.uniqid('', true).'.'.$extension;
    }

    private function temporaryDirectory(): string
    {
        $path = $this->directory().DIRECTORY_SEPARATOR.'tmp-'.uniqid('', true);
        File::ensureDirectoryExists($path);

        return $path;
    }
}
