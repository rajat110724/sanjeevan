<?php

namespace App\Console\Commands;

use App\Support\DesktopPaths;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DesktopSetup extends Command
{
    protected $signature = 'desktop:setup
                            {--force : Run migrations even in production}
                            {--seed : Run database seeders}
                            {--import= : Import a SQL dump file (MySQL mode)}';

    protected $description = 'Prepare the desktop installation (storage, database, migrations)';

    public function handle(): int
    {
        if (! config('desktop.enabled')) {
            $this->warn('DESKTOP_MODE is not enabled. Continuing anyway for build scripts.');
        }

        DesktopPaths::ensureRuntimeDirectories();
        DesktopPaths::ensurePublicStorageLink();

        $connection = (string) config('database.default');

        if ($connection === 'sqlite') {
            $databaseFile = DesktopPaths::sqliteDatabasePath();
            $this->info('SQLite database: '.$databaseFile);
        }

        $importFile = $this->option('import');
        if ($importFile) {
            return $this->importSqlDump($importFile);
        }

        if ($connection === 'sqlite') {
            $this->warn('SQLite: hospital schema requires a MySQL export/import. Skipping migrations.');
            $this->info('Use: php artisan desktop:setup --force --import=backup.sql (MySQL mode recommended).');
            $this->info('Desktop setup complete.');

            return Command::SUCCESS;
        }

        if ($connection === 'mysql') {
            try {
                DB::connection('mysql')->getPdo();
            } catch (\Throwable $e) {
                $this->error('MySQL is not reachable. Start Laragon MySQL, then run desktop:setup again.');
                $this->line($e->getMessage());

                return Command::FAILURE;
            }
        }

        $migrateOptions = [];
        if ($this->option('force')) {
            $migrateOptions['--force'] = true;
        }

        $this->info('Running migrations...');
        Artisan::call('migrate', $migrateOptions);
        $this->line(trim(Artisan::output()));

        if ($this->option('seed')) {
            $this->info('Running seeders...');
            Artisan::call('db:seed', $migrateOptions);
            $this->line(trim(Artisan::output()));
        }

        $this->info('Desktop setup complete.');

        return Command::SUCCESS;
    }

    protected function importSqlDump(string $importFile): int
    {
        $path = realpath($importFile);

        if ($path === false || ! is_file($path)) {
            $this->error('Import file not found: '.$importFile);

            return Command::FAILURE;
        }

        $connection = (string) config('database.default');

        if ($connection === 'sqlite') {
            return $this->importIntoSqlite($path);
        }

        if ($connection !== 'mysql') {
            $this->error('SQL import is supported for mysql and sqlite connections only.');

            return Command::FAILURE;
        }

        return $this->importIntoMysql($path);
    }

    protected function importIntoMysql(string $path): int
    {
        $host = (string) config('database.connections.mysql.host');
        $port = (string) config('database.connections.mysql.port');
        $database = (string) config('database.connections.mysql.database');
        $username = (string) config('database.connections.mysql.username');
        $password = (string) config('database.connections.mysql.password');

        $mysql = $this->resolveMysqlClient();

        if ($mysql === null) {
            $this->error('mysql client not found. Place it in desktop-build/runtime/mysql/bin/ or add it to PATH.');

            return Command::FAILURE;
        }

        $command = escapeshellarg($mysql)
            .' --host='.escapeshellarg($host)
            .' --port='.escapeshellarg($port)
            .' --user='.escapeshellarg($username);

        if ($password !== '') {
            $command .= ' --password='.escapeshellarg($password);
        }

        $command .= ' '.escapeshellarg($database)
            .' < '.escapeshellarg($path);

        $this->info('Importing MySQL dump...');

        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            $this->error('MySQL import failed.');

            if (! empty($output)) {
                $this->line(implode(PHP_EOL, $output));
            }

            return Command::FAILURE;
        }

        $this->info('MySQL import complete.');

        return Command::SUCCESS;
    }

    protected function importIntoSqlite(string $path): int
    {
        $databaseFile = DesktopPaths::sqliteDatabasePath();
        $sql = File::get($path);

        $this->info('Importing SQL into SQLite (best-effort; MySQL-specific syntax may need manual cleanup)...');

        DB::connection('sqlite')->unprepared($sql);

        $this->info('SQLite import finished.');

        return Command::SUCCESS;
    }

    protected function resolveMysqlClient(): ?string
    {
        $candidates = [
            base_path('desktop-build/runtime/mysql/bin/mysql.exe'),
            base_path('desktop/runtime/mysql/bin/mysql.exe'),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        $pathClient = trim((string) shell_exec('where mysql 2>nul'));

        return $pathClient !== '' ? strtok($pathClient, PHP_EOL) : null;
    }
}
