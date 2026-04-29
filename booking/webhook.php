<?php
/**
 * webhook.php — Stripe webhook handler.
 * Confirms bookings when checkout.session.completed fires.
 *
 * POST /booking/webhook.php  (called by Stripe, not by users)
 */

require_once __DIR__ . '/config.php';

// ── Read raw body and signature header ───────────────────────────────────────
$payload   = file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

// ── Load Stripe SDK ───────────────────────────────────────────────────────────
$stripe_init = __DIR__ . '/lib/stripe/init.php';
if (!file_exists($stripe_init)) {
    error_log('[TLR Webhook] Stripe SDK not found at ' . $stripe_init);
    http_response_code(500);
    exit('Stripe SDK not installed.');
}
require_once $stripe_init;

// ── Verify webhook signature ──────────────────────────────────────────────────
try {
    $event = \Stripe\Webhook::constructEvent(
        $payload,
        $sig_header,
        STRIPE_WEBHOOK_SECRET
    );
} catch (\Stripe\Exception\SignatureVerificationException $e) {
    error_log('[TLR Webhook] Signature verification failed: ' . $e->getMessage());
    http_response_code(400);
    exit('Webhook signature verification failed.');
} catch (Exception $e) {
    error_log('[TLR Webhook] Webhook error: ' . $e->getMessage());
    http_response_code(400);
    exit('Webhook error.');
}

// ── Handle events ─────────────────────────────────────────────────────────────
if ($event->type === 'checkout.session.completed') {

    $session    = $event->data->object;
    $booking_id = (int) ($session->metadata->booking_id ?? 0);
    $payment_intent = $session->payment_intent ?? null;

    if (!$booking_id) {
        error_log('[TLR Webhook] checkout.session.completed — no booking_id in metadata.');
        http_response_code(200);
        exit();
    }

    $pdo = get_db();

    try {
        // Update booking to confirmed
        $stmt = $pdo->prepare(
            "UPDATE bookings
             SET status = 'confirmed',
                 deposit_paid = 25.00,
                 stripe_payment_intent = ?
             WHERE id = ?
               AND status = 'pending'"
        );
        $stmt->execute([$payment_intent, $booking_id]);

        // Fetch the booking for emails
        $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? LIMIT 1');
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch();

        if ($booking) {
            send_confirmation_emails($booking);
        } else {
            error_log('[TLR Webhook] Booking not found after confirm: id=' . $booking_id);
        }

    } catch (PDOException $e) {
        error_log('[TLR Webhook] DB error confirming booking ' . $booking_id . ': ' . $e->getMessage());
        // Return 500 so Stripe retries
        http_response_code(500);
        exit('Database error.');
    }
}

// Return 200 for all events (including unhandled types) to stop Stripe retrying
http_response_code(200);
exit();

// ─────────────────────────────────────────────────────────────────────────────

/**
 * Send confirmation email to customer and notification to business owner.
 *
 * @param array $booking  Row from bookings table (PDO::FETCH_ASSOC)
 */
function send_confirmation_emails(array $booking): void
{
    // Load PHPMailer
    $phpmailer_path = __DIR__ . '/lib/phpmailer/src/PHPMailer.php';
    if (!file_exists($phpmailer_path)) {
        error_log('[TLR Webhook] PHPMailer not found at ' . $phpmailer_path . ' — skipping email send.');
        return;
    }

    require_once __DIR__ . '/lib/phpmailer/src/PHPMailer.php';
    require_once __DIR__ . '/lib/phpmailer/src/SMTP.php';
    require_once __DIR__ . '/lib/phpmailer/src/Exception.php';

    // Format booking data
    $name         = $booking['name'];
    $email        = $booking['email'];
    $duration     = (int) $booking['duration'];
    $booking_ref  = $booking['booking_ref'];
    $deposit      = number_format((float) $booking['deposit_paid'], 2);

    $appt_date_obj = DateTime::createFromFormat('Y-m-d', $booking['appointment_date']);
    $formatted_date = $appt_date_obj ? $appt_date_obj->format('l, j F Y') : $booking['appointment_date'];

    $appt_time = substr($booking['appointment_time'], 0, 5); // HH:MM

    // ── Customer email ────────────────────────────────────────────────────────
    $subject_customer = 'Booking Confirmed — The Laser Room Stratford (Ref: ' . $booking_ref . ')';

    $body_customer = "Dear {$name},\n\n"
        . "Your {$duration}-minute appointment on {$formatted_date} at {$appt_time} is confirmed.\n\n"
        . "Booking Reference: {$booking_ref}\n"
        . "Deposit Paid: £{$deposit}\n\n"
        . "Location:\n"
        . "Mansley Business Centre\n"
        . "Timothys Bridge Road\n"
        . "Stratford Enterprise Park\n"
        . "Stratford-upon-Avon\n"
        . "CV37 9NQ\n\n"
        . "Free parking is available outside during your appointment.\n\n"
        . "If you have any questions, please don't hesitate to get in touch:\n"
        . "Phone: 07301 123434\n"
        . "Email: info@thelaserroomstratford.co.uk\n\n"
        . "Please note: your deposit is non-refundable but is transferable to another date.\n\n"
        . "We look forward to seeing you!\n\n"
        . "The Laser Room Stratford Team";

    send_smtp_email($email, $name, $subject_customer, $body_customer);

    // ── Owner notification email ───────────────────────────────────────────────
    $subject_owner = 'New Booking — ' . $name . ' — ' . $formatted_date . ' at ' . $appt_time;

    $body_owner = "New booking received.\n\n"
        . "Booking Ref:    {$booking_ref}\n"
        . "Name:           {$name}\n"
        . "Email:          {$email}\n"
        . "Phone:          {$booking['phone']}\n"
        . "Date:           {$formatted_date}\n"
        . "Time:           {$appt_time}\n"
        . "Duration:       {$duration} minutes\n"
        . "Deposit Paid:   £{$deposit}\n"
        . "Status:         Confirmed\n"
        . "Stripe Session: " . ($booking['stripe_session_id'] ?? 'N/A') . "\n"
        . "Stripe Intent:  " . ($booking['stripe_payment_intent'] ?? 'N/A') . "\n"
        . "Notes:          " . ($booking['notes'] ?? '(none)') . "\n"
        . "Booked At:      " . ($booking['created_at'] ?? '') . "\n";

    send_smtp_email(MAIL_NOTIFY, MAIL_FROM_NAME, $subject_owner, $body_owner);
}

/**
 * Send a plain-text email via SMTP using PHPMailer.
 *
 * @param string $to_email
 * @param string $to_name
 * @param string $subject
 * @param string $body
 */
function send_smtp_email(string $to_email, string $to_name, string $subject, string $body): void
{
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host        = SMTP_HOST;
        $mail->SMTPAuth    = true;
        $mail->Username    = SMTP_USER;
        $mail->Password    = SMTP_PASS;
        $mail->SMTPSecure  = SMTP_SECURE === 'tls'
            ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS
            : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port        = SMTP_PORT;
        $mail->CharSet     = 'UTF-8';

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($to_email, $to_name);
        $mail->Subject     = $subject;
        $mail->Body        = $body;
        $mail->isHTML(false);

        $mail->send();

    } catch (PHPMailer\PHPMailer\Exception $e) {
        error_log('[TLR Webhook] PHPMailer error sending to ' . $to_email . ': ' . $e->getMessage());
    } catch (Exception $e) {
        error_log('[TLR Webhook] Email error: ' . $e->getMessage());
    }
}
