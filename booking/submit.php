<?php
/**
 * submit.php — Accept booking form POST, verify slot, create Stripe Checkout Session.
 *
 * POST /booking/submit.php
 * Body: name, email, phone, notes, duration, date, time, website (honeypot)
 * Response: {"success": true, "checkout_url": "..."} or {"success": false, "error": "..."}
 *
 * Stripe PHP SDK:
 * Download from https://github.com/stripe/stripe-php/releases and place in booking/lib/stripe/
 * The entry point must be at booking/lib/stripe/init.php
 */

require_once __DIR__ . '/config.php';

// ── Read client session (if signed in) ───────────────────────────────────────
$client_id = null;
if (session_status() === PHP_SESSION_NONE) {
    session_name('tlr_client_sess');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
if (!empty($_SESSION['client_id'])) {
    $client_id = (int) $_SESSION['client_id'];
}

// ── Only accept POST ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Method not allowed.'], 405);
}

// ── Honeypot ─────────────────────────────────────────────────────────────────
if (!empty($_POST['website'])) {
    // Bot detected — silently succeed to avoid revealing the trap
    json_response(['success' => true, 'checkout_url' => SITE_URL . '/booking.php']);
}

// ── Sanitise inputs ───────────────────────────────────────────────────────────
$name     = sanitise($_POST['name']     ?? '', 100);
$email    = sanitise($_POST['email']    ?? '', 254);
$phone    = sanitise($_POST['phone']    ?? '', 20);
$notes    = sanitise($_POST['notes']    ?? '', 500);
$duration = (int) ($_POST['duration']   ?? 0);
$date     = sanitise($_POST['date']     ?? '', 10);
$time     = sanitise($_POST['time']     ?? '', 5);

// ── Validate name ─────────────────────────────────────────────────────────────
if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    json_response(['success' => false, 'error' => 'Name must be between 2 and 100 characters.'], 422);
}

// ── Validate email ────────────────────────────────────────────────────────────
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
    json_response(['success' => false, 'error' => 'Please enter a valid email address.'], 422);
}

// ── Validate phone ────────────────────────────────────────────────────────────
if (!preg_match('/^[\d\s\+\-\(\)\.]{7,20}$/', $phone)) {
    json_response(['success' => false, 'error' => 'Please enter a valid phone number (7–20 characters).'], 422);
}

// ── Validate duration ─────────────────────────────────────────────────────────
if (!in_array($duration, [15, 30, 45, 60], true)) {
    json_response(['success' => false, 'error' => 'Duration must be 15, 30, 45, or 60 minutes.'], 422);
}

// ── Validate date ─────────────────────────────────────────────────────────────
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    json_response(['success' => false, 'error' => 'Invalid date format. Use YYYY-MM-DD.'], 422);
}

$tz        = new DateTimeZone(BOOKING_TIMEZONE);
$today     = new DateTime('today', $tz);
$max_date  = (new DateTime('today', $tz))->modify('+' . MAX_DAYS_AHEAD . ' days');

try {
    $appt_date = new DateTime($date, $tz);
} catch (Exception $e) {
    json_response(['success' => false, 'error' => 'Invalid date.'], 422);
}

if ($appt_date->format('Y-m-d') !== $date) {
    json_response(['success' => false, 'error' => 'Invalid date.'], 422);
}

if ($appt_date < $today) {
    json_response(['success' => false, 'error' => 'Appointment date must be today or in the future.'], 422);
}

if ($appt_date > $max_date) {
    json_response(['success' => false, 'error' => 'Appointment date must be within ' . MAX_DAYS_AHEAD . ' days.'], 422);
}

// ── Validate time ─────────────────────────────────────────────────────────────
if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
    json_response(['success' => false, 'error' => 'Invalid time format. Use HH:MM.'], 422);
}

[$time_h, $time_m] = array_map('intval', explode(':', $time));
if ($time_h < 0 || $time_h > 23 || $time_m < 0 || $time_m > 59 || $time_m % 15 !== 0) {
    json_response(['success' => false, 'error' => 'Invalid time value.'], 422);
}

// ── Race condition: re-verify slot is still available ─────────────────────────
$pdo = get_db();

// Calculate appointment end
$end_total_mins = $time_h * 60 + $time_m + $duration;
$appointment_end = sprintf('%02d:%02d:00', intdiv($end_total_mins, 60), $end_total_mins % 60);
$appointment_time_full = sprintf('%02d:%02d:00', $time_h, $time_m);

// Check for overlapping confirmed/pending bookings (including buffer)
$buffer = SLOT_BUFFER_MINS;
$slot_start_buffered = sprintf('%02d:%02d:00',
    intdiv(max(0, $time_h * 60 + $time_m - $buffer), 60),
    max(0, $time_h * 60 + $time_m - $buffer) % 60
);
$slot_end_buffered = sprintf('%02d:%02d:00',
    intdiv($end_total_mins + $buffer, 60),
    ($end_total_mins + $buffer) % 60
);

$stmt = $pdo->prepare(
    "SELECT id FROM bookings
     WHERE appointment_date = ?
       AND status IN ('confirmed', 'pending')
       AND appointment_time < ?
       AND appointment_end  > ?
     LIMIT 1"
);
$stmt->execute([$date, $slot_end_buffered, $slot_start_buffered]);

if ($stmt->fetch()) {
    json_response(['success' => false, 'error' => 'Sorry, that time slot is no longer available. Please choose another.'], 409);
}

// ── Load Stripe SDK ───────────────────────────────────────────────────────────
try {
    $stripe_init = __DIR__ . '/lib/stripe/init.php';
    if (!file_exists($stripe_init)) {
        throw new RuntimeException('Stripe SDK not found.');
    }
    require_once $stripe_init;
} catch (Exception $e) {
    error_log('[TLR Booking] Stripe SDK error: ' . $e->getMessage());
    json_response([
        'success' => false,
        'error'   => 'Payment system unavailable. Please install the Stripe PHP SDK — download from https://github.com/stripe/stripe-php/releases and place in booking/lib/stripe/',
    ], 500);
}

// ── Insert pending booking (transaction) ─────────────────────────────────────
$booking_ref = generate_booking_ref();
$formatted_date = $appt_date->format('l, j F Y'); // e.g. "Monday, 8 April 2026"

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "INSERT INTO bookings
            (booking_ref, name, email, phone, notes, duration,
             appointment_date, appointment_time, appointment_end, status, client_id)
         VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)
         RETURNING id"
    );
    $stmt->execute([
        $booking_ref,
        $name,
        $email,
        $phone,
        $notes ?: null,
        $duration,
        $date,
        $appointment_time_full,
        $appointment_end,
        $client_id,
    ]);

    $booking_id = (int) $stmt->fetchColumn();

    // ── Create Stripe Checkout Session ────────────────────────────────────────
    \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items'           => [[
            'price_data' => [
                'currency'     => 'gbp',
                'unit_amount'  => DEPOSIT_PENCE,
                'product_data' => [
                    'name'        => 'Consultation Deposit — The Laser Room Stratford',
                    'description' => $duration . '-minute appointment on ' . $formatted_date . ' at ' . $time,
                ],
            ],
            'quantity' => 1,
        ]],
        'mode'           => 'payment',
        'success_url'    => SITE_URL . '/booking/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'     => SITE_URL . '/booking/cancel.php',
        'customer_email' => $email,
        'metadata'       => [
            'booking_id'  => $booking_id,
            'booking_ref' => $booking_ref,
        ],
    ]);

    // ── Update booking with Stripe session ID ─────────────────────────────────
    $stmt = $pdo->prepare(
        "UPDATE bookings SET stripe_session_id = ? WHERE id = ?"
    );
    $stmt->execute([$session->id, $booking_id]);

    $pdo->commit();

} catch (\Stripe\Exception\ApiErrorException $e) {
    $pdo->rollBack();
    error_log('[TLR Booking] Stripe API error: ' . $e->getMessage());
    json_response(['success' => false, 'error' => 'Payment system error. Please try again or call us on 07301 123434.'], 502);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[TLR Booking] DB error in submit: ' . $e->getMessage());
    json_response(['success' => false, 'error' => 'Could not save booking. Please try again.'], 500);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[TLR Booking] Unexpected error in submit: ' . $e->getMessage());
    json_response(['success' => false, 'error' => 'An unexpected error occurred. Please try again.'], 500);
}

json_response(['success' => true, 'checkout_url' => $session->url]);
