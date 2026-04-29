<?php
/**
 * Admin Dashboard — The Laser Room Stratford
 */

require_once __DIR__ . '/auth.php';
require_admin();

$page_title  = 'Dashboard';
$active_page = 'dashboard';

$pdo = get_admin_db();

// ── Stats ──────────────────────────────────────────────────────────────────
$total_confirmed = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'")->fetchColumn();
$total_pending   = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE appointment_date = CURRENT_DATE AND status = 'confirmed'");
$stmt->execute();
$today_count = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM bookings
    WHERE EXTRACT(MONTH FROM appointment_date) = EXTRACT(MONTH FROM CURRENT_DATE)
      AND EXTRACT(YEAR  FROM appointment_date) = EXTRACT(YEAR  FROM CURRENT_DATE)
      AND status = 'confirmed'
");
$stmt->execute();
$this_month = (int) $stmt->fetchColumn();

// Next upcoming confirmed appointment
$stmt = $pdo->prepare("
    SELECT * FROM bookings
    WHERE appointment_date >= CURRENT_DATE
      AND status = 'confirmed'
    ORDER BY appointment_date ASC, appointment_time ASC
    LIMIT 1
");
$stmt->execute();
$next_booking = $stmt->fetch();

// ── Recent bookings (last 10) ──────────────────────────────────────────────
$recent = $pdo->query("
    SELECT * FROM bookings
    ORDER BY created_at DESC
    LIMIT 10
")->fetchAll();

require __DIR__ . '/admin-header.php';
?>

<div class="page-header">
  <h1>Dashboard</h1>
  <p>Welcome back. Here's what's happening at The Laser Room.</p>
</div>

<!-- Stat grid -->
<div class="stat-grid">
  <div class="admin-card">
    <div class="stat-number"><?= $today_count ?></div>
    <div class="stat-label">Today's Appointments</div>
  </div>
  <div class="admin-card">
    <div class="stat-number"><?= $this_month ?></div>
    <div class="stat-label">This Month (Confirmed)</div>
  </div>
  <div class="admin-card">
    <div class="stat-number"><?= $total_pending ?></div>
    <div class="stat-label">Pending Payment</div>
  </div>
</div>

<?php if ($next_booking): ?>
<div class="admin-card mb-3">
  <div style="display:flex; align-items:center; gap:0.75rem;">
    <span style="font-size:1.25rem;">📌</span>
    <div>
      <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-secondary); margin-bottom:0.2rem;">Next Appointment</div>
      <strong><?= htmlspecialchars($next_booking['name']) ?></strong>
      &mdash;
      <?= htmlspecialchars(date('D j M Y', strtotime($next_booking['appointment_date']))) ?>
      at
      <?= htmlspecialchars(date('g:ia', strtotime($next_booking['appointment_time']))) ?>
      &mdash;
      <span class="text-muted"><?= (int) $next_booking['duration'] ?> min</span>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Recent bookings -->
<div class="admin-card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
    <h2 style="margin-bottom:0;">Recent Bookings</h2>
    <a href="/manage/bookings.php" class="admin-btn admin-btn-sm admin-btn-secondary">View All</a>
  </div>

  <?php if (empty($recent)): ?>
    <p class="text-muted" style="padding:1rem 0;">No bookings yet.</p>
  <?php else: ?>
  <div class="table-wrap" style="border:none; border-radius:0;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Ref</th>
          <th>Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Duration</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recent as $b): ?>
        <tr>
          <td><span class="text-violet" style="font-family:monospace; font-size:0.8rem;"><?= htmlspecialchars($b['booking_ref']) ?></span></td>
          <td><?= htmlspecialchars($b['name']) ?></td>
          <td><?= htmlspecialchars(date('j M Y', strtotime($b['appointment_date']))) ?></td>
          <td><?= htmlspecialchars(date('g:ia', strtotime($b['appointment_time']))) ?></td>
          <td><?= (int) $b['duration'] ?> min</td>
          <td>
            <span class="status-badge status-<?= htmlspecialchars($b['status']) ?>">
              <?= htmlspecialchars($b['status']) ?>
            </span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/admin-footer.php'; ?>
