<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class DesktopPaths
{
    public static function dataPath(): ?string
    {
        $path = env('DESKTOP_DATA_PATH') ?: config('desktop.data_path');

        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        return rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
    }

    public static function ensureRuntimeDirectories(): void
    {
        $directories = [
            storage_path('app'),
            storage_path('app/public'),
            storage_path('app/backup'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
        ];

        foreach ($directories as $directory) {
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
        }
    }

    public static function ensurePublicStorageLink(): void
    {
        $link = public_path('storage');
        $target = storage_path('app/public');

        if (self::storageLinkExists($link)) {
            return;
        }

        if (! is_dir($target)) {
            mkdir($target, 0755, true);
        }

        if (DIRECTORY_SEPARATOR === '\\') {
            self::createWindowsJunction($link, $target);

            return;
        }

        if (@symlink($target, $link)) {
            return;
        }

        self::mirrorDirectory($target, $link);
    }

    protected static function storageLinkExists(string $link): bool
    {
        if (is_link($link) || is_dir($link)) {
            return true;
        }

        if (DIRECTORY_SEPARATOR === '\\' && file_exists($link)) {
            return true;
        }

        return false;
    }

    public static function sqliteDatabasePath(): string
    {
        $configured = (string) config('database.connections.sqlite.database');

        if ($configured !== '' && $configured !== ':memory:') {
            $dir = dirname($configured);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            if (! is_file($configured)) {
                touch($configured);
            }

            return $configured;
        }

        $dataPath = self::dataPath();
        $databaseDir = $dataPath
            ? $dataPath.DIRECTORY_SEPARATOR.'database'
            : database_path();

        if (! is_dir($databaseDir)) {
            mkdir($databaseDir, 0755, true);
        }

        $databaseFile = $databaseDir.DIRECTORY_SEPARATOR.'database.sqlite';

        if (! is_file($databaseFile)) {
            touch($databaseFile);
        }

        return $databaseFile;
    }

    protected static function createWindowsJunction(string $link, string $target): void
    {
        $link = str_replace('/', '\\', $link);
        $target = str_replace('/', '\\', $target);

        $command = 'cmd /C mklink /J '
            .escapeshellarg($link).' '
            .escapeshellarg($target);

        exec($command, $output, $exitCode);

        if ($exitCode !== 0 && ! is_dir($link)) {
            self::mirrorDirectory($target, $link);
        }
    }

    protected static function mirrorDirectory(string $source, string $destination): void
    {
        if (! is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        if (! is_dir($source)) {
            return;
        }

        foreach (File::allFiles($source) as $file) {
            $relative = str_replace($source.DIRECTORY_SEPARATOR, '', $file->getPathname());
            $copyTo = $destination.DIRECTORY_SEPARATOR.$relative;
            $copyDir = dirname($copyTo);

            if (! is_dir($copyDir)) {
                mkdir($copyDir, 0755, true);
            }

            if (! is_file($copyTo)) {
                copy($file->getPathname(), $copyTo);
            }
        }
    }
}
