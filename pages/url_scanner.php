<?php
/**
 * URL Scanner Input Screen
 */

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'validator.php';

$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$urlInput = '';
$sourceNote = '';
$validation = ['valid' => false, 'errors' => [], 'data' => ['url_input' => '', 'source_note' => '']];

if ($submitted) {
    $validation = validate_url_input(
        (string) ($_POST['url_input'] ?? ''),
        (string) ($_POST['source_note'] ?? '')
    );
    $urlInput = $validation['data']['url_input'];
    $sourceNote = $validation['data']['source_note'];
}
?>

<section class="page-header">
    <h1 class="page-title">URL Scanner</h1>
    <p class="page-subtitle">Validate suspicious website links before opening them.</p>
</section>

<div class="card">
    <div id="client-alert-url" class="alert alert-error" hidden></div>
    <?php render_validation_feedback($submitted, $validation, 'URL Scanner'); ?>

    <form method="post" action="<?php echo e(page_url('url')); ?>" data-scanner-form="url" novalidate>
        <div class="form-group">
            <label class="form-label" for="url_input">Website URL <span aria-hidden="true">*</span></label>
            <input
                type="url"
                id="url_input"
                name="url_input"
                class="form-control"
                maxlength="500"
                placeholder="https://example.com/verify-account"
                value="<?php echo e($urlInput); ?>"
                required
            >
            <p class="form-hint">Include http:// or https:// at the beginning of the link.</p>
        </div>

        <div class="form-group">
            <label class="form-label" for="source_note">Where did you receive this link? (Optional)</label>
            <input
                type="text"
                id="source_note"
                name="source_note"
                class="form-control"
                maxlength="150"
                placeholder="e.g., SMS, WhatsApp forward, Email"
                value="<?php echo e($sourceNote); ?>"
            >
        </div>

        <div class="button-row">
            <button type="submit" class="btn btn-primary">Validate URL Input</button>
            <button type="button" class="btn btn-secondary" data-clear-form="url">Clear</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Milestone 1 Status</h2>
    <p class="card-text" style="margin-bottom: 0;">
        URL format validation and Clear functionality are active. Domain reputation checks and phishing link rules
        will be added in Milestone 2.
    </p>
</div>
