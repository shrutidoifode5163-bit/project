<?php
/**
 * Shared View and Utility Helpers for Scamlytics
 */

/**
 * Safely escape output for HTML rendering.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build a clean internal route URL.
 */
function page_url(string $page): string
{
    return 'index.php?page=' . urlencode($page);
}

/**
 * Return all allowed application routes with metadata.
 *
 * @return array<string, array{title: string, file: string}>
 */
function get_app_routes(): array
{
    return [
        'dashboard' => [
            'title' => 'Dashboard',
            'file' => 'dashboard.php',
        ],
        'message' => [
            'title' => 'Message Scanner',
            'file' => 'message_scanner.php',
        ],
        'url' => [
            'title' => 'URL Scanner',
            'file' => 'url_scanner.php',
        ],
        'offer' => [
            'title' => 'Offer Scanner',
            'file' => 'offer_scanner.php',
        ],
        'history' => [
            'title' => 'Scan History',
            'file' => 'history.php',
        ],
        'about' => [
            'title' => 'About Scamlytics',
            'file' => 'about.php',
        ],
    ];
}
