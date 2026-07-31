<?php

namespace App\Console\Commands;

use App\Support\DesktopPaths;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DesktopDbExport extends Command
{
    protected $signature = 'desktop:db-export
                            {--output= : Output .sql file path}';

    protected $description = 'Export the desktop database to a SQL file';

    public function handle(): int
    {
        $connection = (string) config('database.default');
        $output = $this->option('output');

        if ($output === null || $output === '') {
            $exportDir = storage_path('app/backup');
            if (! is_dir($exportDir)) {
                mkdir($exportDir, 0755, true);
            }
            $output = $exportDir.DIRECTORY_SEPARATOR.'desktop_export_'.date('Y-m-d_His').'.sql';
        }

        if ($connection === 'mysql') {
            return $this->exportMysql($output);
        }

        if ($connection === 'sqlite') {
            return $this->exportSqlite($output);
        }

        $this->error('Export is supported for mysql and sqlite connections only.');

        return Command::FAILURE;
    }

    protected function exportMysql(string $output): int
    {
        try {
            $result = createDatabaseBackup();
            if ($this->option('output')) {
                File::move($result['path'], $output);
                $this->info('Export saved: '.$output);
            } else {
                $this->info('Export saved: '.$result['path']);
            }

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return Command::FAILURE;
        }
    }

    protected function exportSqlite(string $output): int
    {
        $databaseFile = DesktopPaths::sqliteDatabasePath();

        if (! is_file($databaseFile)) {
            $this->error('SQLite database file not found.');

            return Command::FAILURE;
        }

        $sqlite3 = $this->resolveSqlite3Binary();

        if ($sqlite3 === null) {
            $this->error('sqlite3.exe not found. Copy it into desktop-build/runtime/sqlite/ or add it to PATH.');

            return Command::FAILURE;
        }

        $command = escapeshellarg($sqlite3)
            .' '.escapeshellarg($databaseFile)
            .' .dump > '.escapeshellarg($output);

        exec($command, $dumpOutput, $exitCode);

        if ($exitCode !== 0 || ! is_file($output)) {
            $this->error('SQLite export failed.');

            return Command::FAILURE;
        }

        $this->info('Export saved: '.$output);

        return Command::SUCCESS;
    }

    protected function resolveSqlite3Binary(): ?string
    {
        $candidates = [
            base_path('desktop-build/runtime/sqlite/sqlite3.exe'),
            base_path('desktop-build/runtime/php/sqlite3.exe'),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        $pathClient = trim((string) shell_exec('where sqlite3 2>nul'));

        return $pathClient !== '' ? strtok($pathClient, PHP_EOL) : null;
    }
}
