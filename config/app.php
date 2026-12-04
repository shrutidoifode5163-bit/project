<?php
/**
 * Application Configuration for Scamlytics
 *
 * Configures core paths, runtime error settings, and application constants
 * suitable for local PHP execution on desktop and Android environments.
 */

if (defined('SCAMLYTICS_CONFIG_LOADED')) {
    return;
}
define('SCAMLYTICS_CONFIG_LOADED', true);

define('APP_NAME', 'Scamlytics');
define('APP_SUBTITLE', 'Smart Scam Analytics');
define('APP_VERSION', '0.5.0');
define('APP_MILESTONE', 'Milestone 1 – Foundation & Input Screens (~50%)');

define('BASE_PATH', dirname(__DIR__));
define('DB_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'database');
define('DB_PATH', DB_DIR . DIRECTORY_SEPARATOR . 'scamlytics.sqlite');
define('LOG_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'logs');

// Ensure logs directory exists before configuring error log path.
if (!is_dir(LOG_DIR)) {
    @mkdir(LOG_DIR, 0755, true);
}

// Configure PHP runtime for safe local execution without exposing raw errors in UI.
date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', LOG_DIR . DIRECTORY_SEPARATOR . 'php_errors.log');

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'error_handler.php';
