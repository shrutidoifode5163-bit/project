<?php
/**
 * About Application Screen
 */
?>

<section class="page-header">
    <h1 class="page-title">About <?php echo e(APP_NAME); ?></h1>
    <p class="page-subtitle">Final-Year Diploma in Computer Engineering Project</p>
</section>

<div class="card">
    <h2 class="card-title">Project Overview</h2>
    <p class="card-text">
        <strong><?php echo e(APP_NAME); ?> (<?php echo e(APP_SUBTITLE); ?>)</strong> is an educational mobile-friendly application designed
        to help everyday users inspect suspicious messages, links, and online offers before taking action.
    </p>
    <p class="card-text" style="margin-bottom: 0;">
        The project is built using <strong>PHP, HTML, CSS, vanilla JavaScript, and SQLite</strong> so it can run locally
        on a device and be packaged inside a lightweight Android WebView wrapper in the final phase.
    </p>
</div>

<div class="card">
    <h2 class="card-title">Technical Details</h2>
    <ul class="info-list">
        <li>
            <span class="info-label">Application Version</span>
            <span class="info-value">v<?php echo e(APP_VERSION); ?></span>
        </li>
        <li>
            <span class="info-label">Current Stage</span>
            <span class="info-value"><?php echo e(APP_MILESTONE); ?></span>
        </li>
        <li>
            <span class="info-label">Backend Runtime</span>
            <span class="info-value">PHP <?php echo e(PHP_VERSION); ?> (Local)</span>
        </li>
        <li>
            <span class="info-label">Database</span>
            <span class="info-value">SQLite (PDO)</span>
        </li>
    </ul>
</div>

<div class="card">
    <h2 class="card-title">Milestone 1 Scope vs. Next Phase</h2>
    <p class="card-text"><strong>Completed in Milestone 1 (~50%):</strong></p>
    <ul class="plain-list">
        <li>Project directory structure and PHP runtime configuration.</li>
        <li>SQLite database connection, schema, and initialization script.</li>
        <li>Common layout, responsive blue-and-white theme, and bottom navigation.</li>
        <li>Dashboard, Message Scanner, URL Scanner, Offer Scanner, and About screens with input validation and Clear buttons.</li>
    </ul>

    <p class="card-text" style="margin-top: 14px;"><strong>Planned for Next Milestone:</strong></p>
    <ul class="plain-list">
        <li>Scam detection rule engine and full keyword database.</li>
        <li>Risk-scoring calculations and full scan result integration.</li>
        <li>Scan history listing and filtering.</li>
        <li>Android WebView wrapper and APK packaging.</li>
    </ul>
</div>
