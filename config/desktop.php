<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Desktop Mode
    |--------------------------------------------------------------------------
    |
    | Enabled when the app runs as a Windows desktop package (PHP Desktop).
    | Set DESKTOP_MODE=true only in the desktop .env — web hosting is unaffected.
    |
    */

    'enabled' => (bool) env('DESKTOP_MODE', false),

    /*
    |--------------------------------------------------------------------------
    | Writable Data Directory
    |--------------------------------------------------------------------------
    |
    | When installed under Program Files, logs/uploads/cache live here instead
    | of inside the read-only install folder. Leave empty to use project storage/.
    |
    */

    'data_path' => env('DESKTOP_DATA_PATH', ''),

    /*
    |--------------------------------------------------------------------------
    | Local Server
    |--------------------------------------------------------------------------
    */

    'host' => env('DESKTOP_HOST', '127.0.0.1'),
    'port' => (int) env('DESKTOP_PORT', 8000),

];
