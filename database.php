
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - DATABASE CONNECTION
|--------------------------------------------------------------------------
| Connects the PHP application to Supabase PostgreSQL.
| Requires config.php and the PHP pdo_pgsql extension.
*/

require_once __DIR__ . '/config.php';

/**
 * Return the application's PDO database connection.
 *
 * The connection is created only once per PHP request.
 */
function db(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    if (!database_configured()) {
        error_log('VELKORAN: Database environment variables are incomplete.');

        throw new RuntimeException(
            'Database configuration is unavailable.'
        );
    }

    if (!extension_loaded('pdo_pgsql')) {
        error_log('VELKORAN: PDO PostgreSQL extension is not installed.');

        throw new RuntimeException(
            'Database driver is unavailable.'
        );
    }

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;sslmode=require',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    try {
        $connection = new PDO(
            $dsn,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => true,
                PDO::ATTR_PERSISTENT => false,
                PDO::ATTR_STRINGIFY_FETCHES => false
            ]
        );

        $connection->exec(
            "SET TIME ZONE 'Asia/Kolkata'"
        );

        return $connection;

    } catch (PDOException $exception) {
        error_log(
            'VELKORAN database connection failed: ' .
            $exception->getMessage()
        );

        throw new RuntimeException(
            'Unable to connect to the database.'
        );
    }
}

/**
 * Execute a prepared SQL query safely.
 */
function db_query(
    string $sql,
    array $parameters = []
): PDOStatement {
    $statement = db()->prepare($sql);
    $statement->execute($parameters);

    return $statement;
}

/**
 * Fetch one database record.
 */
function db_fetch_one(
    string $sql,
    array $parameters = []
): ?array {
    $result = db_query($sql, $parameters)->fetch();

    return $result === false ? null : $result;
}

/**
 * Fetch multiple database records.
 */
function db_fetch_all(
    string $sql,
    array $parameters = []
): array {
    return db_query($sql, $parameters)->fetchAll();
}

/**
 * Insert, update, or delete records.
 *
 * Returns the number of affected rows.
 */
function db_execute(
    string $sql,
    array $parameters = []
): int {
    return db_query($sql, $parameters)->rowCount();
}
