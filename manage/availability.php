<?php
/**
 * Availability — The Laser Room Stratford Admin
 * Edit weekly opening hours (Sun–Sat).
 */

require_once __DIR__ . '/auth.php';
require_admin();

$page_title  = 'Availability';
$active_page = 'availability';

$pdo    = get_admin_db();
$csrf   = csrf_token();
$notice = '';
$errors = [];

// Day labels indexed Sun=0 … Sat=6
$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

// ── Handle POST ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request token. Please refresh and try again.';
    } else {
        $rows = [];
        for ($d = 0; $d <= 6; $d++) {
            $is_active  = isset($_POST['active'][$d]) ? 1 : 0;
            $start_time = trim($_POST['start'][$d]  ?? '');
            $end_time   = trim($_POST['end'][$d]    ?? '');

            // Validate only active days need valid times
            if ($is_active) {
                if (!preg_match('/^\d{2}:\d{2}$/', $start_time) ||
                    !preg_match('/^\d{2}:\d{2}$/', $end_time)) {
                    $errors[] = "Invalid time for {$days[$d]}.";
                    continue;
                }
                if ($start_time >= $end_time) {
                    $errors[] = "On {$days[$d]}, start time must be before end time.";
                    continue;
                }
            }

            $rows[$d] = [
                'day_of_week' => $d,
                'is_active'   => $is_active,
                'start_time'  => $start_time ?: null,
                'end_time'    => $end_time   ?: null,
            ];
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                INSERT INTO availability (day_of_week, is_active, start_time, end_time)
                VALUES (:day_of_week, :is_active, :start_time, :end_time)
                ON CONFLICT (day_of_week) DO UPDATE SET
                    is_active  = EXCLUDED.is_active,
                    start_time = EXCLUDED.start_time,
                    end_time   = EXCLUDED.end_time
            ");
            foreach ($rows as $row) {
                $stmt->execute($row);
            }
            $notice = 'Availability updated successfully.';
        }
    }
}

// ── Fetch current availability ─────────────────────────────────────────────
$avail_rows = $pdo->query("SELECT * FROM availability ORDER BY day_of_week ASC")->fetchAll();

// Index by day_of_week for easy access
$avail = [];
foreach ($avail_rows as $row) {
    $avail[(int) $row['day_of_week']] = $row;
}

// Defaults for days with no DB row yet
for ($d = 0; $d <= 6; $d++) {
    if (!isset($avail[$d])) {
        $avail[$d] = [
            'day_of_week' => $d,
            'is_active'   => 0,
            'start_time'  => '09:00',
            'end_time'    => '17:00',
        ];
    }
}

require __DIR__ . '/admin-header.php';
?>

<div class="page-header">
  <h1>Availability</h1>
  <p>Set the days and hours you accept bookings each week.</p>
</div>

<?php if ($notice): ?>
  <div class="alert alert-success"><?= htmlspecialchars($notice) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $e): ?>
      <div><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <form method="POST" action="/manage/availability.php" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <!-- Column headings -->
    <div style="display:grid; grid-template-columns:1.5rem 130px 1fr 1fr; gap:1rem; padding:0 0 0.5rem; border-bottom:1px solid var(--border);">
      <div></div>
      <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-secondary);">Day</div>
      <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-secondary);">Open from</div>
      <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-secondary);">Close at</div>
    </div>

    <div class="avail-grid">
      <?php for ($d = 0; $d <= 6; $d++): ?>
        <?php $row = $avail[$d]; $active = (bool) $row['is_active']; ?>
      <div class="avail-row">
        <!-- Active checkbox -->
        <div>
          <input
            type="checkbox"
            id="active_<?= $d ?>"
            name="active[<?= $d ?>]"
            value="1"
            <?= $active ? 'checked' : '' ?>
            onchange="toggleDay(<?= $d ?>, this.checked)"
          >
        </div>

        <!-- Day name -->
        <label for="active_<?= $d ?>" class="avail-day-name" style="cursor:pointer;">
          <?= $days[$d] ?>
        </label>

        <!-- Start time -->
        <input
          type="time"
          id="start_<?= $d ?>"
          name="start[<?= $d ?>]"
          value="<?= htmlspecialchars(substr($row['start_time'] ?? '09:00', 0, 5)) ?>"
          <?= !$active ? 'disabled' : '' ?>
          style="max-width:140px; <?= !$active ? 'opacity:0.35;' : '' ?>"
        >

        <!-- End time -->
        <input
          type="time"
          id="end_<?= $d ?>"
          name="end[<?= $d ?>]"
          value="<?= htmlspecialchars(substr($row['end_time'] ?? '17:00', 0, 5)) ?>"
          <?= !$active ? 'disabled' : '' ?>
          style="max-width:140px; <?= !$active ? 'opacity:0.35;' : '' ?>"
        >
      </div>
      <?php endfor; ?>
    </div>

    <div>
      <button type="submit" class="admin-btn">Save Availability</button>
    </div>
  </form>
</div>

<script>
function toggleDay(d, active) {
  var start = document.getElementById('start_' + d);
  var end   = document.getElementById('end_'   + d);
  start.disabled = !active;
  end.disabled   = !active;
  start.style.opacity = active ? '1' : '0.35';
  end.style.opacity   = active ? '1' : '0.35';
}
</script>

<?php require __DIR__ . '/admin-footer.php'; ?>
