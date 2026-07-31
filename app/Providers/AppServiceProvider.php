<?php

namespace App\Providers;

use App\Support\DesktopPaths;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if (! filter_var(env('DESKTOP_MODE', false), FILTER_VALIDATE_BOOLEAN)) {
            return;
        }

        $dataPath = DesktopPaths::dataPath();

        if ($dataPath !== null) {
            $this->app->useStoragePath($dataPath.DIRECTORY_SEPARATOR.'storage');

            Config::set(
                'database.connections.sqlite.database',
                $dataPath.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'database.sqlite'
            );
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (! filter_var(env('DESKTOP_MODE', false), FILTER_VALIDATE_BOOLEAN)) {
            return;
        }

        DesktopPaths::ensureRuntimeDirectories();
        DesktopPaths::ensurePublicStorageLink();
    }
}
