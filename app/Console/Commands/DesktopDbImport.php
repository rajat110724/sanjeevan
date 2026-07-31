<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class DesktopDbImport extends Command
{
    protected $signature = 'desktop:db-import
                            {file : Path to the .sql dump file}
                            {--force : Run without confirmation}';

    protected $description = 'Import a SQL dump into the desktop database';

    public function handle(): int
    {
        $file = (string) $this->argument('file');

        if (! $this->option('force') && ! $this->confirm('This will import SQL into the current database. Continue?')) {
            $this->warn('Import cancelled.');

            return Command::SUCCESS;
        }

        Artisan::call('desktop:setup', [
            '--force' => true,
            '--import' => $file,
        ]);

        $output = trim(Artisan::output());
        if ($output !== '') {
            $this->line($output);
        }

        return Command::SUCCESS;
    }
}
