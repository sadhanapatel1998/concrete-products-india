<?php
/**
 * Concrete Products India (CPI) — Consultation Form Handler
 *
 * Implements server-side validation, sanitisation, CSRF verification,
 * honeypot spam protection, and PHPMailer-ready SMTP dispatch.
 * Never returns fake success when email delivery is not configured.
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

// 1. CSRF Check
if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'status' => 'error', 'message' => 'Security token mismatch. Please refresh the page and try again.']);
    exit;
}

// 2. Honeypot Spam Check
if (!empty($_POST['website_url'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'status' => 'error', 'message' => 'Invalid submission detected.']);
    exit;
}

// 3. Collect & Sanitise Inputs
$fields = [
    'full_name'           => trim((string)($_POST['full_name'] ?? '')),
    'organisation_name'   => trim((string)($_POST['organisation_name'] ?? '')),
    'mobile_number'       => trim((string)($_POST['mobile_number'] ?? '')),
    'email_address'       => trim((string)($_POST['email_address'] ?? '')),
    'project_location'    => trim((string)($_POST['project_location'] ?? '')),
    'enquiry_category'    => trim((string)($_POST['enquiry_category'] ?? '')),
    'building_type'       => trim((string)($_POST['building_type'] ?? '')),
    'required_service'    => trim((string)($_POST['required_service'] ?? '')),
    'project_stage'       => trim((string)($_POST['project_stage'] ?? '')),
    'project_description' => trim((string)($_POST['project_description'] ?? '')),
];

$errors = [];
foreach ($fields as $key => $val) {
    if ($val === '') {
        $errors[$key] = 'This field is required.';
    }
}

if ($fields['email_address'] !== '' && !filter_var($fields['email_address'], FILTER_VALIDATE_EMAIL)) {
    $errors['email_address'] = 'Please enter a valid email address.';
}

if ($fields['mobile_number'] !== '' && !preg_match('/^[+\d\s\-()]{8,20}$/', $fields['mobile_number'])) {
    $errors['mobile_number'] = 'Please enter a valid contact number.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'ok'      => false,
        'status'  => 'error',
        'message' => 'Please complete all required fields accurately.',
        'errors'  => $errors,
    ]);
    exit;
}

// 4. Check SMTP / PHPMailer Configuration
$mailCfg = $siteConfig['mail'] ?? [];
$isMailConfigured = !empty($mailCfg['enabled'])
    && !empty($mailCfg['smtp_host'])
    && !empty($mailCfg['smtp_user'])
    && !empty($mailCfg['smtp_pass'])
    && !empty($mailCfg['to_email']);

if (!$isMailConfigured) {
    // Do NOT fake a successful email delivery when SMTP is unconfigured
    http_response_code(503);
    echo json_encode([
        'ok'      => false,
        'status'  => 'warning',
        'message' => 'Your enquiry details were validated, but email delivery (SMTP) is not yet configured on this server. Please configure CPI SMTP environment variables or contact CPI directly via phone/email.',
    ]);
    exit;
}

// 5. PHPMailer Integration (when vendor/autoload.php or PHPMailer is installed)
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    http_response_code(503);
    echo json_encode([
        'ok'      => false,
        'status'  => 'warning',
        'message' => 'PHPMailer is not installed in /vendor. Run "composer require phpmailer/phpmailer" to enable SMTP delivery.',
    ]);
    exit;
}

require_once $autoloadPath;

try {
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $mailCfg['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $mailCfg['smtp_user'];
    $mail->Password   = $mailCfg['smtp_pass'];
    $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $mailCfg['smtp_port'];

    $mail->setFrom($mailCfg['from_email'], $mailCfg['from_name']);
    $mail->addAddress($mailCfg['to_email']);
    $mail->addReplyTo($fields['email_address'], $fields['full_name']);

    $mail->Subject = 'New Consultation Enquiry: ' . $fields['required_service'] . ' (' . $fields['project_location'] . ')';
    $bodyLines = [];
    foreach ($fields as $k => $v) {
        $label = ucwords(str_replace('_', ' ', $k));
        $bodyLines[] = "{$label}: {$v}";
    }
    $mail->Body = implode("\n", $bodyLines);
    $mail->send();

    echo json_encode([
        'ok'      => true,
        'status'  => 'success',
        'message' => 'Thank you. Your technical consultation enquiry has been submitted to Concrete Products India.',
    ]);
} catch (\Throwable $ex) {
    http_response_code(500);
    echo json_encode([
        'ok'      => false,
        'status'  => 'error',
        'message' => 'Unable to send enquiry at this time. Please contact CPI directly.',
    ]);
}
