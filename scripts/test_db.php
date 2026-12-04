<?php
/**
 * SQLite Database Connectivity Test Script
 *
 * Run via CLI: php scripts/test_db.php
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'init_db.php';

echo "=== Scamlytics Database Connectivity Test ===" . PHP_EOL;

$status = initialize_database();
if (!$status['connected']) {
    fwrite(STDERR, "[FAIL] Could not connect to SQLite: " . $status['error'] . PHP_EOL);
    exit(1);
}

echo "[PASS] Connected to SQLite at: " . DB_PATH . PHP_EOL;

$expectedTables = ['app_info', 'scam_keywords', 'scans'];
foreach ($expectedTables as $table) {
    if (in_array($table, $status['tables'], true)) {
        echo "[PASS] Table exists: {$table}" . PHP_EOL;
    } else {
        fwrite(STDERR, "[FAIL] Missing table: {$table}" . PHP_EOL);
        exit(1);
    }
}

$pdo = get_db_connection();
$versionRow = $pdo->query("SELECT sqlite_version() AS version")->fetch();
echo "[PASS] SQLite version: " . ($versionRow['version'] ?? 'unknown') . PHP_EOL;

$infoRows = $pdo->query("SELECT key, value FROM app_info ORDER BY key")->fetchAll();
foreach ($infoRows as $row) {
    echo "[INFO] {$row['key']} = {$row['value']}" . PHP_EOL;
}

echo "=== All database connectivity checks passed ===" . PHP_EOL;
