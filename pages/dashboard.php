<?php
/**
 * Home Dashboard Screen
 */

$dbStatus = get_db_status();
$savedScansCount = 0;

if ($dbStatus['connected'] && in_array('scans', $dbStatus['tables'], true)) {
    try {
        $pdo = get_db_connection();
        $savedScansCount = (int) $pdo->query('SELECT COUNT(*) FROM scans')->fetchColumn();
    } catch (Throwable $e) {
        scamlytics_log_error('DASHBOARD_QUERY', $e->getMessage(), $e->getFile(), $e->getLine());
    }
}
?>

<section class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Choose a scanner module to test input validation and navigation.</p>
</section>

<div class="card hero-card">
    <h2 class="card-title">Welcome to <?php echo e(APP_NAME); ?></h2>
    <p class="card-text">
        Scamlytics is a student-built Smart Scam Analytics application for checking suspicious SMS/chat messages,
        web links, and online offers.
    </p>
    <span class="badge badge-ready"><?php echo e(APP_MILESTONE); ?></span>
</div>

<div class="card-grid">
    <article class="card action-card">
        <div>
            <div class="action-card-head">
                <span class="icon-box" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Message Scanner</h2>
                    <span class="badge badge-ok">Input Ready</span>
                </div>
            </div>
            <p class="card-text">Enter suspicious SMS, WhatsApp, or email text for input validation.</p>
        </div>
        <a href="<?php echo e(page_url('message')); ?>" class="btn btn-primary">Open Message Scanner</a>
    </article>

    <article class="card action-card">
        <div>
            <div class="action-card-head">
                <span class="icon-box" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">URL Scanner</h2>
                    <span class="badge badge-ok">Input Ready</span>
                </div>
            </div>
            <p class="card-text">Paste a website link or short URL to verify format and prepare for inspection.</p>
        </div>
        <a href="<?php echo e(page_url('url')); ?>" class="btn btn-primary">Open URL Scanner</a>
    </article>

    <article class="card action-card">
        <div>
            <div class="action-card-head">
                <span class="icon-box" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Offer Scanner</h2>
                    <span class="badge badge-ok">Input Ready</span>
                </div>
            </div>
            <p class="card-text">Submit job, prize, or discount offer details for basic input verification.</p>
        </div>
        <a href="<?php echo e(page_url('offer')); ?>" class="btn btn-primary">Open Offer Scanner</a>
    </article>

    <article class="card action-card">
        <div>
            <div class="action-card-head">
                <span class="icon-box icon-box-muted" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Scan History</h2>
                    <span class="badge badge-pending">Milestone 2</span>
                </div>
            </div>
            <p class="card-text">Saved scan results and filtering will be added in the next milestone.</p>
        </div>
        <a href="<?php echo e(page_url('history')); ?>" class="btn btn-secondary">View Placeholder</a>
    </article>
</div>

<section class="card">
    <h2 class="card-title">System &amp; Database Status</h2>
    <ul class="info-list">
        <li>
            <span class="info-label">SQLite Connection</span>
            <span class="info-value">
                <?php if ($dbStatus['connected']): ?>
                    <span class="badge badge-ok">Connected</span>
                <?php else: ?>
                    <span class="badge badge-pending">Not Connected</span>
                <?php endif; ?>
            </span>
        </li>
        <li>
            <span class="info-label">Initialized Tables</span>
            <span class="info-value"><?php echo e((string) count($dbStatus['tables'])); ?></span>
        </li>
        <li>
            <span class="info-label">Saved Scans</span>
            <span class="info-value"><?php echo e((string) $savedScansCount); ?></span>
        </li>
        <li>
            <span class="info-label">Detection Rule Engine</span>
            <span class="info-value"><span class="badge badge-pending">Scheduled for Milestone 2</span></span>
        </li>
    </ul>
</section>
