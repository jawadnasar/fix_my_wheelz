<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// PHP 8.5 prints database-driver deprecations while configuration loads,
// before Laravel's error handler is registered. Keep those off the page.
set_error_handler(static function (int $severity): bool {
    return in_array($severity, [E_DEPRECATED, E_USER_DEPRECATED], true);
});

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
