<?php
/**
 * Basic Error and Exception Handling
 *
 * Logs PHP errors/exceptions to logs/app.log and displays a friendly
 * message instead of raw PHP errors or stack traces.
 */

/**
 * Append an error entry to the application log file.
 */
function scamlytics_log_error(string $level, string $message, string $file = '', int $line = 0): void
{
    $logFile = defined('LOG_DIR')
        ? LOG_DIR . DIRECTORY_SEPARATOR . 'app.log'
        : dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'app.log';

    $timestamp = date('Y-m-d H:i:s');
    $location = $file !== '' ? " in {$file}:{$line}" : '';
    $entry = "[{$timestamp}] [{$level}] {$message}{$location}" . PHP_EOL;

    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

/**
 * Custom PHP error handler.
 */
function scamlytics_error_handler(int $severity, string $message, string $file, int $line): bool
{
    if (!(error_reporting() & $severity)) {
        return false;
    }

    scamlytics_log_error('PHP_ERROR', $message, $file, $line);

    // Convert recoverable notices/warnings into log entries without crashing UI.
    return true;
}

/**
 * Custom uncaught exception handler.
 */
function scamlytics_exception_handler(Throwable $exception): void
{
    scamlytics_log_error(
        'EXCEPTION',
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    );

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Application Error: ' . $exception->getMessage() . PHP_EOL);
        exit(1);
    }

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>Error - Scamlytics</title>'
        . '<style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:24px;color:#1e293b;}'
        . '.err-box{max-width:520px;margin:40px auto;background:#fff;border:1px solid #cbd5e1;border-radius:10px;padding:20px;}'
        . 'h1{font-size:18px;color:#1d4ed8;margin:0 0 8px;}p{font-size:14px;line-height:1.5;margin:0 0 12px;}'
        . 'a{color:#1d4ed8;text-decoration:none;font-weight:600;}</style></head><body>'
        . '<div class="err-box"><h1>Something went wrong</h1>'
        . '<p>Scamlytics encountered an internal error while processing your request. Details have been recorded in the application log.</p>'
        . '<a href="index.php">Return to Dashboard</a></div></body></html>';
    exit(1);
}

set_error_handler('scamlytics_error_handler');
set_exception_handler('scamlytics_exception_handler');
