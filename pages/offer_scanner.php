<?php
/**
 * Offer Scanner Input Screen
 */

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'validator.php';

$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$offerTitle = '';
$offerDetails = '';
$offerContact = '';
$validation = [
    'valid' => false,
    'errors' => [],
    'data' => ['offer_title' => '', 'offer_details' => '', 'offer_contact' => ''],
];

if ($submitted) {
    $validation = validate_offer_input(
        (string) ($_POST['offer_title'] ?? ''),
        (string) ($_POST['offer_details'] ?? ''),
        (string) ($_POST['offer_contact'] ?? '')
    );
    $offerTitle = $validation['data']['offer_title'];
    $offerDetails = $validation['data']['offer_details'];
    $offerContact = $validation['data']['offer_contact'];
}
?>

<section class="page-header">
    <h1 class="page-title">Offer Scanner</h1>
    <p class="page-subtitle">Check suspicious job, lottery, cashback, or discount offers.</p>
</section>

<div class="card">
    <div id="client-alert-offer" class="alert alert-error" hidden></div>
    <?php render_validation_feedback($submitted, $validation, 'Offer Scanner'); ?>

    <form method="post" action="<?php echo e(page_url('offer')); ?>" data-scanner-form="offer" novalidate>
        <div class="form-group">
            <label class="form-label" for="offer_title">Offer Title / Headline <span aria-hidden="true">*</span></label>
            <input
                type="text"
                id="offer_title"
                name="offer_title"
                class="form-control"
                maxlength="120"
                placeholder="e.g., Work From Home ₹5000/day or Free Smartphone Prize"
                value="<?php echo e($offerTitle); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="offer_details">Offer Description / Terms <span aria-hidden="true">*</span></label>
            <textarea
                id="offer_details"
                name="offer_details"
                class="form-control"
                maxlength="2000"
                placeholder="Describe the offer message, fee request, or instructions..."
                required
            ><?php echo e($offerDetails); ?></textarea>
            <p class="form-hint">Minimum 10 characters. Maximum 2000 characters.</p>
        </div>

        <div class="form-group">
            <label class="form-label" for="offer_contact">Contact / Link Mentioned (Optional)</label>
            <input
                type="text"
                id="offer_contact"
                name="offer_contact"
                class="form-control"
                maxlength="150"
                placeholder="e.g., Telegram handle, phone number, or URL"
                value="<?php echo e($offerContact); ?>"
            >
        </div>

        <div class="button-row">
            <button type="submit" class="btn btn-primary">Validate Offer Input</button>
            <button type="button" class="btn btn-secondary" data-clear-form="offer">Clear</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Milestone 1 Status</h2>
    <p class="card-text" style="margin-bottom: 0;">
        Offer input verification and Clear functionality are active. Automated scam pattern scoring
        will be connected in Milestone 2.
    </p>
</div>
