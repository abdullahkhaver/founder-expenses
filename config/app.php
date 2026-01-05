<?php
// config/app.php

// --------------------------------------------------
// Load .env manually (no composer, no libs)
// --------------------------------------------------
$envPath = __DIR__ . '/../.env';

if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, "\" \t\n\r\0\x0B");

        $_ENV[$key] = $value;
    }
}

// --------------------------------------------------
// Global config helper
// --------------------------------------------------
function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}

// --------------------------------------------------
// App settings
// --------------------------------------------------
define('APP_NAME', env('APP_NAME', 'App'));
define('APP_ENV', env('APP_ENV', 'production'));
define('APP_DEBUG', env('APP_DEBUG', false));
define('APP_URL', env('APP_URL', ''));

// --------------------------------------------------
// Error reporting (local only)
// --------------------------------------------------
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
}
