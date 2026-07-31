<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DatabaseBackUp extends Command
{
    protected $signature = 'database:backup';

    protected $description = 'Create a MySQL database backup file';

    public function handle()
    {
        try {
            $result = createDatabaseBackup();
            $this->info('Backup created: ' . $result['filename']);

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return Command::FAILURE;
        }
    }
}
