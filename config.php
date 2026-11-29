
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - MAIN APPLICATION CONFIGURATION
|--------------------------------------------------------------------------
| All configuration is loaded from server environment variables.
| Never commit database passwords or private API keys to GitHub.
*/

if (!defined('VELKORAN_CONFIG_LOADED')) {
    define('VELKORAN_CONFIG_LOADED', true);
}

/**
 * Read an environment variable safely.
 */
function app_env(string $name, string $default = ''): string
{
    $value = getenv($name);

    if ($value === false || $value === '') {
        return $default;
    }

    return trim($value);
}

/**
 * Application information.
 */
define('APP_NAME', 'VELKORAN');

define(
    'APP_ENV',
    app_env('APP_ENV', 'production')
);

define(
    'APP_URL',
    rtrim(app_env('APP_URL', ''), '/')
);

define(
    'APP_TIMEZONE',
    app_env('APP_TIMEZONE', 'Asia/Kolkata')
);

define(
    'APP_DEBUG',
    app_env('APP_DEBUG', 'false') === 'true'
);

/**
 * Set application timezone.
 */
date_default_timezone_set(APP_TIMEZONE);

/**
 * Supabase project configuration.
 *
 * The publishable key is intended for public client-side use.
 * Never expose a secret/service-role key in browser code.
 */
define(
    'SUPABASE_URL',
    rtrim(app_env('SUPABASE_URL'), '/')
);

define(
    'SUPABASE_PUBLISHABLE_KEY',
    app_env('SUPABASE_PUBLISHABLE_KEY')
);

/**
 * PostgreSQL database connection settings.
 *
 * These values must be configured in the hosting environment.
 */
define(
    'DB_HOST',
    app_env('DB_HOST')
);

define(
    'DB_PORT',
    app_env('DB_PORT', '6543')
);

define(
    'DB_NAME',
    app_env('DB_NAME', 'postgres')
);

define(
    'DB_USER',
    app_env('DB_USER')
);

define(
    'DB_PASS',
    app_env('DB_PASS')
);

/**
 * Check whether database configuration is available.
 */
function database_configured(): bool
{
    return (
        DB_HOST !== '' &&
        DB_USER !== '' &&
        DB_PASS !== '' &&
        ctype_digit(DB_PORT)
    );
}

/**
 * Check whether Supabase configuration is available.
 */
function supabase_configured(): bool
{
    return (
        SUPABASE_URL !== '' &&
        filter_var(SUPABASE_URL, FILTER_VALIDATE_URL) !== false &&
        SUPABASE_PUBLISHABLE_KEY !== ''
    );
}

/**
 * Standard application response.
 */
function app_response(
    bool $success,
    string $message,
    array $data = []
): array {
    return [
        'success' => $success,
        'message' => $message,
        'data' => $data
    ];
}

/**
 * Safe JSON output helper.
 */
function app_json_response(
    array $response,
    int $statusCode = 200
): never {
    http_response_code($statusCode);

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    echo json_encode(
        $response,
        JSON_UNESCAPED_SLASHES |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

/**
 * Prevent accidental debug information from reaching visitors.
 */
if (!APP_DEBUG) {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
