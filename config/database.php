
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN DATABASE CONFIGURATION
|--------------------------------------------------------------------------
| MySQL database connection using PDO.
| Never place database credentials in public frontend files.
*/

function database_config(string $key, string $default = ''): string
{
    $value = getenv($key);

    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

/**
 * Get a reusable PDO database connection.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = database_config('DB_HOST');
    $port = database_config('DB_PORT', '3306');
    $name = database_config('DB_NAME');
    $user = database_config('DB_USER');
    $pass = database_config('DB_PASS');

    if (
        $host === '' ||
        $name === '' ||
        $user === ''
    ) {
        error_log('VELKORAN: Database configuration is incomplete.');

        throw new RuntimeException(
            'Database configuration is incomplete. Please contact the administrator.'
        );
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $name
    );

    try {
        $pdo = new PDO(
            $dsn,
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ]
        );

        return $pdo;

    } catch (PDOException $exception) {

        // Detailed error goes only to the server log.
        error_log(
            'VELKORAN database connection failed: ' .
            $exception->getMessage()
        );

        // Do not reveal database details to website visitors.
        throw new RuntimeException(
            'Unable to connect to the database. Please try again later.'
        );
    }
}
