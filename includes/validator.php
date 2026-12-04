<?php
/**
 * Basic Input Validation Helpers for Scamlytics (Milestone 1)
 */

/**
 * Validate Message Scanner form fields.
 *
 * @return array{valid: bool, errors: array<int, string>, data: array{message_text: string, sender_info: string}}
 */
function validate_message_input(string $messageText, string $senderInfo = ''): array
{
    $messageText = trim($messageText);
    $senderInfo = trim($senderInfo);
    $errors = [];

    if ($messageText === '') {
        $errors[] = 'Please enter a message to check.';
    } else {
        $len = strlen($messageText);
        if ($len < 5) {
            $errors[] = 'Message text must be at least 5 characters long.';
        } elseif ($len > 2000) {
            $errors[] = 'Message text cannot exceed 2000 characters.';
        }
    }

    if (strlen($senderInfo) > 100) {
        $errors[] = 'Sender name or number cannot exceed 100 characters.';
    }

    return [
        'valid' => count($errors) === 0,
        'errors' => $errors,
        'data' => [
            'message_text' => $messageText,
            'sender_info' => $senderInfo,
        ],
    ];
}

/**
 * Validate URL Scanner form fields.
 *
 * @return array{valid: bool, errors: array<int, string>, data: array{url_input: string, source_note: string}}
 */
function validate_url_input(string $urlInput, string $sourceNote = ''): array
{
    $urlInput = trim($urlInput);
    $sourceNote = trim($sourceNote);
    $errors = [];

    if ($urlInput === '') {
        $errors[] = 'Please enter a website URL to check.';
    } elseif (strlen($urlInput) > 500) {
        $errors[] = 'URL length cannot exceed 500 characters.';
    } elseif (filter_var($urlInput, FILTER_VALIDATE_URL) === false) {
        $errors[] = 'Please enter a valid URL including http:// or https://.';
    } else {
        $parts = parse_url($urlInput);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = $parts['host'] ?? '';

        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            $errors[] = 'Only standard http:// or https:// links with a valid domain are supported.';
        }
    }

    if (strlen($sourceNote) > 150) {
        $errors[] = 'Source note cannot exceed 150 characters.';
    }

    return [
        'valid' => count($errors) === 0,
        'errors' => $errors,
        'data' => [
            'url_input' => $urlInput,
            'source_note' => $sourceNote,
        ],
    ];
}

/**
 * Validate Offer Scanner form fields.
 *
 * @return array{valid: bool, errors: array<int, string>, data: array{offer_title: string, offer_details: string, offer_contact: string}}
 */
function validate_offer_input(string $offerTitle, string $offerDetails, string $offerContact = ''): array
{
    $offerTitle = trim($offerTitle);
    $offerDetails = trim($offerDetails);
    $offerContact = trim($offerContact);
    $errors = [];

    if ($offerTitle === '') {
        $errors[] = 'Please enter an offer title or headline.';
    } elseif (strlen($offerTitle) < 3 || strlen($offerTitle) > 120) {
        $errors[] = 'Offer title must be between 3 and 120 characters.';
    }

    if ($offerDetails === '') {
        $errors[] = 'Please enter the offer description or terms.';
    } elseif (strlen($offerDetails) < 10 || strlen($offerDetails) > 2000) {
        $errors[] = 'Offer description must be between 10 and 2000 characters.';
    }

    if (strlen($offerContact) > 150) {
        $errors[] = 'Contact or link field cannot exceed 150 characters.';
    }

    return [
        'valid' => count($errors) === 0,
        'errors' => $errors,
        'data' => [
            'offer_title' => $offerTitle,
            'offer_details' => $offerDetails,
            'offer_contact' => $offerContact,
        ],
    ];
}

/**
 * Render consistent validation feedback HTML for scanner screens.
 */
function render_validation_feedback(bool $submitted, array $validation, string $scannerName): void
{
    if (!$submitted) {
        return;
    }

    if (!$validation['valid']) {
        echo '<div class="alert alert-error" role="alert" data-server-alert="true">';
        echo '<strong>Please fix the following input issue(s):</strong><ul>';
        foreach ($validation['errors'] as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
        return;
    }

    echo '<div class="alert alert-success" role="status" data-server-alert="true">';
    echo '<strong>' . e($scannerName) . ' input accepted and validated.</strong> ';
    echo 'Milestone 1 verifies form input only; automated scam scoring and rule checks will be added in Milestone 2.';
    echo '</div>';
}
