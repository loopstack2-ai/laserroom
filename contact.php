<?php
/**
 * contact.php — Booking Enquiry Form Handler
 * The Laser Room Stratford — thelaserroomstratford.co.uk
 *
 * Accepts POST only. Returns JSON response.
 * PHP 7.4+. No external dependencies.
 *
 * Fields: name, phone, email, treatment_interest, message,
 *         preferred_contact_time, website (honeypot — must be empty)
 */

// ─── CORS: same-origin only ───────────────────────────────────────────────────
header('Access-Control-Allow-Origin: https://www.thelaserroomstratford.co.uk');
header('Content-Type: application/json; charset=UTF-8');

// ─── Only allow POST ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Please submit the form correctly.'
    ]);
    exit;
}

// ─── Configuration ────────────────────────────────────────────────────────────
define('CLINIC_EMAIL',   'info@thelaserroomstratford.co.uk');
define('CLINIC_NAME',    'The Laser Room Stratford');
define('CLINIC_PHONE',   '07301 123434');
define('MAIL_SUBJECT',   'New Booking Enquiry — The Laser Room Stratford');
define('FROM_ADDRESS',   'noreply@thelaserroomstratford.co.uk');
define('FROM_NAME',      'The Laser Room Stratford Website');

// ─── Honeypot spam check ──────────────────────────────────────────────────────
// The 'website' field must be empty. Bots fill it in; humans don't see it.
$honeypot = isset($_POST['website']) ? trim($_POST['website']) : '';
if ($honeypot !== '') {
    // Silently accept — don't tip off bots that they've been caught
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Thank you. Your enquiry has been received.'
    ]);
    exit;
}

// ─── Helper: sanitise a plain text field ─────────────────────────────────────
function sanitise_text(string $value): string
{
    $value = trim($value);
    $value = strip_tags($value);
    $value = htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $value;
}

// ─── Collect and sanitise fields ─────────────────────────────────────────────
$raw_name                  = $_POST['name']                  ?? '';
$raw_phone                 = $_POST['phone']                 ?? '';
$raw_email                 = $_POST['email']                 ?? '';
$raw_treatment_interest    = $_POST['treatment_interest']    ?? '';
$raw_message               = $_POST['message']               ?? '';
$raw_preferred_contact_time = $_POST['preferred_contact_time'] ?? '';

$name                   = sanitise_text($raw_name);
$phone                  = sanitise_text($raw_phone);
$email                  = filter_var(trim($raw_email), FILTER_SANITIZE_EMAIL);
$treatment_interest     = sanitise_text($raw_treatment_interest);
$message                = sanitise_text($raw_message);
$preferred_contact_time = sanitise_text($raw_preferred_contact_time);

// ─── Validation ───────────────────────────────────────────────────────────────
$errors = [];

// Name: required, 2–100 chars
if (empty($name)) {
    $errors[] = 'Please enter your full name.';
} elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors[] = 'Name must be between 2 and 100 characters.';
}

// Phone: required, digits/spaces/+-() only, 7–20 chars
if (empty($phone)) {
    $errors[] = 'Please enter your phone number.';
} elseif (!preg_match('/^[\d\s\+\-\(\)]{7,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}

// Email: required, valid format
if (empty($email)) {
    $errors[] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
} elseif (mb_strlen($email) > 254) {
    $errors[] = 'Email address is too long.';
}

// Treatment interest: required + whitelist (checked together before early return)
$allowed_treatments = [
    'Laser Hair Removal',
    'Laser Tattoo Removal',
    'Dermaplane & Microneedling',
    'Carbon Laser Facial',
    '7-in-1 Facial',
    'Other / Not Sure',
];
if (empty($treatment_interest)) {
    $errors[] = 'Please select a treatment you are interested in.';
} elseif (!in_array($treatment_interest, $allowed_treatments, true)) {
    $errors[] = 'Please select a valid treatment option.';
}

// Message: optional but cap length
if (mb_strlen($message) > 2000) {
    $errors[] = 'Message must be under 2000 characters.';
}

// Preferred contact time: optional, cap length
if (mb_strlen($preferred_contact_time) > 200) {
    $errors[] = 'Preferred contact time must be under 200 characters.';
}

// Return all validation errors (whitelist included — no bypass possible)
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);
    exit;
}

// ─── Build notification email to clinic ──────────────────────────────────────
$to      = CLINIC_EMAIL;
$subject = MAIL_SUBJECT;

$body_lines = [
    '================================================',
    'NEW BOOKING ENQUIRY — The Laser Room Stratford',
    '================================================',
    '',
    'Submitted: ' . date('D, d M Y \a\t H:i T'),
    '',
    '--- CONTACT DETAILS ---',
    'Name:                  ' . $name,
    'Phone:                 ' . $phone,
    'Email:                 ' . $email,
    '',
    '--- ENQUIRY DETAILS ---',
    'Treatment Interest:    ' . $treatment_interest,
    'Preferred Contact Time: ' . ($preferred_contact_time ?: 'Not specified'),
    '',
    '--- MESSAGE ---',
    ($message ?: '(No message provided)'),
    '',
    '================================================',
    'Reply directly to this email to contact the client.',
    '================================================',
];

$body = implode("\r\n", $body_lines);

// ─── Email headers (notification to clinic) ──────────────────────────────────
$headers_notification  = 'From: ' . FROM_NAME . ' <' . FROM_ADDRESS . '>' . "\r\n";
$headers_notification .= 'Reply-To: ' . $name . ' <' . $email . '>' . "\r\n";
$headers_notification .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
$headers_notification .= 'MIME-Version: 1.0' . "\r\n";
$headers_notification .= 'Content-Type: text/plain; charset=UTF-8' . "\r\n";
$headers_notification .= 'Content-Transfer-Encoding: 8bit' . "\r\n";

// ─── Build auto-reply email to client ────────────────────────────────────────
$autoreply_subject = 'Your Enquiry — The Laser Room Stratford';

$autoreply_lines = [
    'Dear ' . $name . ',',
    '',
    'Thank you for contacting The Laser Room Stratford.',
    '',
    'We have received your enquiry about ' . $treatment_interest . ' and',
    'a member of our team will be in touch within 24 hours.',
    '',
    'In the meantime, if you have an urgent question please don\'t hesitate',
    'to call us directly:',
    '',
    '  Phone: ' . CLINIC_PHONE,
    '  Email: ' . CLINIC_EMAIL,
    '',
    'Our opening hours are:',
    '  Monday – Friday:   9AM – 6PM',
    '  Saturday – Sunday: 11AM – 4PM',
    '',
    'We look forward to speaking with you.',
    '',
    'Warm regards,',
    '',
    'The Team at The Laser Room Stratford',
    'thelaserroomstratford.co.uk',
    CLINIC_PHONE,
    '',
    '---',
    'The Mansley Business Centre',
    'Timothys Bridge Road, Stratford Enterprise Park',
    'Stratford-upon-Avon, Warwickshire, CV37 9NQ',
    '',
    'This is an automated confirmation email.',
    'Please do not reply to this message — reply to the team directly',
    'at ' . CLINIC_EMAIL . ' or call ' . CLINIC_PHONE . '.',
];

$autoreply_body = implode("\r\n", $autoreply_lines);

// ─── Auto-reply headers ───────────────────────────────────────────────────────
$headers_autoreply  = 'From: ' . CLINIC_NAME . ' <' . CLINIC_EMAIL . '>' . "\r\n";
$headers_autoreply .= 'Reply-To: ' . CLINIC_NAME . ' <' . CLINIC_EMAIL . '>' . "\r\n";
$headers_autoreply .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
$headers_autoreply .= 'MIME-Version: 1.0' . "\r\n";
$headers_autoreply .= 'Content-Type: text/plain; charset=UTF-8' . "\r\n";
$headers_autoreply .= 'Content-Transfer-Encoding: 8bit' . "\r\n";

// ─── Send emails ──────────────────────────────────────────────────────────────
$notification_sent = mail($to, $subject, $body, $headers_notification);
$autoreply_sent    = mail($email, $autoreply_subject, $autoreply_body, $headers_autoreply);

if (!$autoreply_sent) {
    error_log('[TLR contact.php] auto-reply mail() failed for enquiry from: ' . $email . ' at ' . date('c'));
}

// ─── Response ────────────────────────────────────────────────────────────────
if ($notification_sent) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Thank you, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '. Your enquiry has been sent. We will be in touch within 24 hours. You should also receive a confirmation email shortly.'
    ]);
} else {
    // mail() failed — log it server-side, return a friendly error
    http_response_code(500);
    error_log('[TLR contact.php] mail() failed for enquiry from: ' . $email . ' at ' . date('c'));
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was a problem sending your enquiry. Please call us directly on ' . CLINIC_PHONE . ' or email ' . CLINIC_EMAIL . '.'
    ]);
}
exit;
