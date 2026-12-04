<?php
/**
 * Message Scanner Input Screen
 */

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'validator.php';

$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$messageText = '';
$senderInfo = '';
$validation = ['valid' => false, 'errors' => [], 'data' => ['message_text' => '', 'sender_info' => '']];

if ($submitted) {
    $validation = validate_message_input(
        (string) ($_POST['message_text'] ?? ''),
        (string) ($_POST['sender_info'] ?? '')
    );
    $messageText = $validation['data']['message_text'];
    $senderInfo = $validation['data']['sender_info'];
}
?>

<section class="page-header">
    <h1 class="page-title">Message Scanner</h1>
    <p class="page-subtitle">Check suspicious SMS, WhatsApp, or email message text.</p>
</section>

<div class="card">
    <div id="client-alert-message" class="alert alert-error" hidden></div>
    <?php render_validation_feedback($submitted, $validation, 'Message Scanner'); ?>

    <form method="post" action="<?php echo e(page_url('message')); ?>" data-scanner-form="message" novalidate>
        <div class="form-group">
            <label class="form-label" for="sender_info">Sender Name / Number (Optional)</label>
            <input
                type="text"
                id="sender_info"
                name="sender_info"
                class="form-control"
                maxlength="100"
                placeholder="e.g., +91-98XXXXXXXX or UnknownBank"
                value="<?php echo e($senderInfo); ?>"
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="message_text">Suspicious Message Content <span aria-hidden="true">*</span></label>
            <textarea
                id="message_text"
                name="message_text"
                class="form-control"
                maxlength="2000"
                placeholder="Paste the SMS, WhatsApp, or email text here..."
                required
            ><?php echo e($messageText); ?></textarea>
            <p class="form-hint">Minimum 5 characters. Maximum 2000 characters.</p>
        </div>

        <div class="button-row">
            <button type="submit" class="btn btn-primary">Validate Message Input</button>
            <button type="button" class="btn btn-secondary" data-clear-form="message">Clear</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Milestone 1 Status</h2>
    <p class="card-text" style="margin-bottom: 0;">
        Input acceptance, validation, and Clear functionality are active. Keyword detection and risk scoring
        will be connected in Milestone 2.
    </p>
</div>
