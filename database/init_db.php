<?php
/**
 * Database Initialization Script
 *
 * Creates the SQLite database file and required tables from schema.sql.
 * Can be executed from the command line: php database/init_db.php
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'db.php';

/**
 * Initialize the Scamlytics SQLite database schema.
 */
function initialize_database(): array
{
    $schemaFile = __DIR__ . DIRECTORY_SEPARATOR . 'schema.sql';
    if (!file_exists($schemaFile)) {
        throw new RuntimeException('Schema file not found: ' . $schemaFile);
    }

    $sql = file_get_contents($schemaFile);
    if ($sql === false) {
        throw new RuntimeException('Failed to read schema.sql.');
    }

    $pdo = get_db_connection();
    $pdo->exec($sql);

    $stmt = $pdo->prepare(
        "INSERT INTO app_info (key, value, updated_at)
         VALUES (:key, :value, datetime('now', 'localtime'))
         ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = excluded.updated_at"
    );

    $metadata = [
        'app_name' => APP_NAME,
        'milestone' => APP_MILESTONE,
        'schema_version' => '1.0',
    ];

    foreach ($metadata as $key => $value) {
        $stmt->execute([':key' => $key, ':value' => $value]);
    }

    return get_db_status();
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $result = initialize_database();
    if ($result['connected']) {
        echo "Scamlytics SQLite database initialized successfully." . PHP_EOL;
        echo "Database path: " . DB_PATH . PHP_EOL;
        echo "Tables: " . implode(', ', $result['tables']) . PHP_EOL;
        exit(0);
    }

    fwrite(STDERR, "Database initialization failed: " . $result['error'] . PHP_EOL);
    exit(1);
}
