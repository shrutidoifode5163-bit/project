<?php
/**
 * Scan History Placeholder Screen (Planned for Milestone 2)
 */
?>

<section class="page-header">
    <h1 class="page-title">Scan History</h1>
    <p class="page-subtitle">Placeholder screen for upcoming Milestone 2 features.</p>
</section>

<div class="card">
    <div class="action-card-head">
        <span class="icon-box icon-box-muted" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </span>
        <div>
            <h2 class="card-title">Coming in Milestone 2</h2>
            <span class="badge badge-pending">Not Yet Implemented</span>
        </div>
    </div>

    <div class="alert alert-info" style="margin-top: 10px;">
        Scan history recording, risk score display, and filtering are intentionally deferred to Milestone 2.
        No fake or sample scan history entries are shown here.
    </div>

    <p class="card-text">
        The SQLite <code>scans</code> table schema is already created and ready for integration once the
        scam detection rule engine is implemented.
    </p>

    <div class="button-row">
        <a href="<?php echo e(page_url('dashboard')); ?>" class="btn btn-primary">Back to Dashboard</a>
        <a href="<?php echo e(page_url('message')); ?>" class="btn btn-secondary">Try Message Scanner</a>
    </div>
</div>
