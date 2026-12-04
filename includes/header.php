<?php
/**
 * Common Page Header and Scamlytics Top App Bar
 *
 * Expects $pageTitle (string) and $activePage (string) to be set by index.php.
 */

$displayTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' – ' . APP_NAME
    : APP_NAME . ' – ' . APP_SUBTITLE;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($displayTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="app-header">
        <div class="container header-inner">
            <a href="<?php echo e(page_url('dashboard')); ?>" class="brand" aria-label="Scamlytics Home">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name"><?php echo e(APP_NAME); ?></span>
                    <span class="brand-tagline"><?php echo e(APP_SUBTITLE); ?></span>
                </span>
            </a>
            <span class="milestone-chip">Milestone 1</span>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
