<?php
/**
 * get-slots.php — Return available booking slots for a given date and duration.
 *
 * GET /booking/get-slots.php?date=YYYY-MM-DD&duration=N
 * Response: {"slots": ["09:00", ...], "date": "...", "duration": N}
 */

require_once __DIR__ . '/config.php';

// ── Only accept GET ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'error' => 'Method not allowed.'], 405);
}

// ── Validate date ────────────────────────────────────────────────────────────
$raw_date = sanitise($_GET['date'] ?? '', 10);

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw_date)) {
    json_response(['success' => false, 'error' => 'Invalid date format. Use YYYY-MM-DD.'], 400);
}

$tz      = new DateTimeZone(BOOKING_TIMEZONE);
$today   = new DateTime('today', $tz);
$maxDate = (new DateTime('today', $tz))->modify('+' . MAX_DAYS_AHEAD . ' days');

try {
    $date = new DateTime($raw_date, $tz);
} catch (Exception $e) {
    json_response(['success' => false, 'error' => 'Invalid date.'], 400);
}

// Validate date is a real calendar date
if ($date->format('Y-m-d') !== $raw_date) {
    json_response(['success' => false, 'error' => 'Invalid date.'], 400);
}

if ($date < $today) {
    json_response(['success' => false, 'error' => 'Date must be today or in the future.'], 400);
}

if ($date > $maxDate) {
    json_response(['success' => false, 'error' => 'Date must be within ' . MAX_DAYS_AHEAD . ' days.'], 400);
}

// ── Validate duration ────────────────────────────────────────────────────────
$duration = (int) ($_GET['duration'] ?? 0);

if (!in_array($duration, [15, 30, 45, 60], true)) {
    json_response(['success' => false, 'error' => 'Duration must be 15, 30, 45, or 60.'], 400);
}

// ── Database queries ─────────────────────────────────────────────────────────
$pdo      = get_db();
$date_str = $date->format('Y-m-d');

// Check blocked_dates
$stmt = $pdo->prepare('SELECT id FROM blocked_dates WHERE blocked_date = ? LIMIT 1');
$stmt->execute([$date_str]);
if ($stmt->fetch()) {
    json_response(['slots' => [], 'blocked' => true, 'date' => $date_str, 'duration' => $duration]);
}

// Get availability for this day_of_week (PHP: 0=Sun ... 6=Sat, same as MySQL convention here)
$day_of_week = (int) $date->format('w'); // 0=Sun, 6=Sat
$stmt = $pdo->prepare('SELECT is_active, start_time, end_time FROM availability WHERE day_of_week = ? LIMIT 1');
$stmt->execute([$day_of_week]);
$avail = $stmt->fetch();

if (!$avail || (int) $avail['is_active'] === 0) {
    json_response(['slots' => [], 'day_off' => true, 'date' => $date_str, 'duration' => $duration]);
}

// ── Generate all candidate slots ─────────────────────────────────────────────
// start_time to (end_time - duration), stepping every 15 minutes
$start_mins = time_to_mins($avail['start_time']);
$end_mins   = time_to_mins($avail['end_time']);
$last_start = $end_mins - $duration; // latest a slot can start

$all_slots = [];
for ($m = $start_mins; $m <= $last_start; $m += 15) {
    $all_slots[] = mins_to_time($m);
}

// ── Fetch confirmed bookings for this date ────────────────────────────────────
$stmt = $pdo->prepare(
    "SELECT appointment_time, appointment_end
     FROM bookings
     WHERE appointment_date = ?
       AND status IN ('confirmed', 'pending')"
);
$stmt->execute([$date_str]);
$booked = $stmt->fetchAll();

// ── Remove blocked slots (booked +/- buffer) ──────────────────────────────────
$buffer = SLOT_BUFFER_MINS;

$blocked_mins = [];
foreach ($booked as $b) {
    $b_start = time_to_mins($b['appointment_time']);
    $b_end   = time_to_mins($b['appointment_end']);

    // Block any candidate slot whose window overlaps the booked window + buffer
    // A candidate slot [s, s+duration] conflicts with booked [b_start, b_end] if:
    //   s + duration + buffer > b_start  AND  s < b_end + buffer
    foreach ($all_slots as $slot) {
        $s = time_to_mins($slot);
        if (($s + $duration + $buffer) > $b_start && $s < ($b_end + $buffer)) {
            $blocked_mins[$s] = true;
        }
    }
}

$available = [];
foreach ($all_slots as $slot) {
    $s = time_to_mins($slot);
    if (!isset($blocked_mins[$s])) {
        $available[] = $slot;
    }
}

json_response(['slots' => $available, 'date' => $date_str, 'duration' => $duration]);

// ── Helpers ───────────────────────────────────────────────────────────────────
/**
 * Convert a TIME string (HH:MM or HH:MM:SS) to total minutes from midnight.
 */
function time_to_mins(string $t): int {
    $parts = explode(':', $t);
    return ((int) $parts[0]) * 60 + ((int) $parts[1]);
}

/**
 * Convert total minutes from midnight to HH:MM string.
 */
function mins_to_time(int $m): string {
    return sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
}
