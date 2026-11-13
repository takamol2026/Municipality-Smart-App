<?php

namespace App\Console\Commands;

use App\Services\BackupManager;
use Illuminate\Console\Command;
use Throwable;

class CreateDailyBackup extends Command
{
    protected $signature = 'backup:daily';

    protected $description = 'Save the daily backup file';

    public function handle(BackupManager $backups): int
    {
        set_time_limit(0);

        try {
            $name = $backups->createDaily();
        } catch (Throwable $exception) {
            report($exception);
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info($name ?? 'already-saved');

        return self::SUCCESS;
    }
}
