<?php
/**
 * SQLite Database Connection Helper
 *
 * Provides a single reusable PDO connection to the local SQLite database.
 */

require_once __DIR__ . DIRECTORY_SEPARATOR . 'app.php';

/**
 * Create or reuse a PDO connection to the Scamlytics SQLite database.
 */
function get_db_connection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!is_dir(DB_DIR)) {
        @mkdir(DB_DIR, 0755, true);
    }

    if (!extension_loaded('pdo_sqlite')) {
        throw new RuntimeException('PHP pdo_sqlite extension is not enabled.');
    }

    $dsn = 'sqlite:' . DB_PATH;
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    return $pdo;
}

/**
 * Check database connection and inspect initialized tables.
 *
 * @return array{connected: bool, db_exists: bool, tables: array<int, string>, error: string}
 */
function get_db_status(): array
{
    $status = [
        'connected' => false,
        'db_exists' => file_exists(DB_PATH),
        'tables' => [],
        'error' => '',
    ];

    try {
        $pdo = get_db_connection();
        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
        $status['tables'] = $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
        $status['connected'] = true;
        $status['db_exists'] = file_exists(DB_PATH);
    } catch (Throwable $e) {
        scamlytics_log_error('DB_ERROR', $e->getMessage(), $e->getFile(), $e->getLine());
        $status['error'] = 'Database connection failed.';
    }

    return $status;
}
