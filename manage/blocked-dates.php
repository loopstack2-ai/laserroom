<?php
/**
 * Blocked Dates — The Laser Room Stratford Admin
 */

require_once __DIR__ . '/auth.php';
require_admin();

$page_title  = 'Blocked Dates';
$active_page = 'blocked-dates';

$pdo    = get_admin_db();
$csrf   = csrf_token();
$notice = '';
$error  = '';

// ── Handle POST actions ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token. Please refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        // ── Add blocked date ───────────────────────────────────────────────
        if ($action === 'add') {
            $date   = trim($_POST['blocked_date'] ?? '');
            $reason = trim(substr($_POST['reason'] ?? '', 0, 255));

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $error = 'Please enter a valid date.';
            } elseif (strtotime($date) === false) {
                $error = 'The date provided is not valid.';
            } else {
                // Check for duplicate
                $check = $pdo->prepare("SELECT id FROM blocked_dates WHERE blocked_date = ?");
                $check->execute([$date]);
                if ($check->fetch()) {
                    $error = 'That date is already blocked.';
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO blocked_dates (blocked_date, reason)
                        VALUES (?, ?)
                    ");
                    $stmt->execute([$date, $reason ?: null]);
                    $notice = 'Date blocked: ' . date('j F Y', strtotime($date));
                }
            }
        }

        // ── Delete blocked date ────────────────────────────────────────────
        elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("DELETE FROM blocked_dates WHERE id = ?");
                $stmt->execute([$id]);
                if ($stmt->rowCount()) {
                    $notice = 'Blocked date removed.';
                } else {
                    $error = 'Date not found.';
                }
            }
        }
    }
}

// ── Fetch all blocked dates ────────────────────────────────────────────────
$blocked = $pdo->query("
    SELECT * FROM blocked_dates
    ORDER BY blocked_date ASC
")->fetchAll();

require __DIR__ . '/admin-header.php';
?>

<div class="page-header">
  <h1>Blocked Dates</h1>
  <p>Dates on which no bookings can be made (holidays, closures, etc.).</p>
</div>

<?php if ($notice): ?>
  <div class="alert alert-success"><?= htmlspecialchars($notice) ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Add blocked date -->
<div class="admin-card mb-3">
  <h2>Block a Date</h2>
  <form method="POST" action="/manage/blocked-dates.php" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <input type="hidden" name="action"     value="add">

    <div class="form-row" style="grid-template-columns: 1fr 2fr auto; align-items: flex-end;">
      <div class="form-group">
        <label for="blocked-date">Date</label>
        <input
          type="date"
          id="blocked-date"
          name="blocked_date"
          min="<?= date('Y-m-d') ?>"
          required
        >
      </div>
      <div class="form-group">
        <label for="reason">Reason <span class="text-muted">(optional)</span></label>
        <input
          type="text"
          id="reason"
          name="reason"
          maxlength="255"
          placeholder="e.g. Bank holiday, staff training…"
        >
      </div>
      <div class="form-group">
        <label>&nbsp;</label>
        <button type="submit" class="admin-btn">Block Date</button>
      </div>
    </div>
  </form>
</div>

<!-- Current blocked dates -->
<div class="admin-card" style="padding:0;">
  <div style="padding:1.25rem 1.5rem 0.75rem; border-bottom:1px solid var(--border);">
    <h2 style="margin-bottom:0;">Currently Blocked (<?= count($blocked) ?>)</h2>
  </div>

  <?php if (empty($blocked)): ?>
    <p class="text-muted" style="padding:1.5rem;">No dates are currently blocked.</p>
  <?php else: ?>
  <div class="table-wrap" style="border:none; border-radius:0;">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Day</th>
          <th>Reason</th>
          <th>Added</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($blocked as $bd): ?>
        <tr>
          <td><strong><?= htmlspecialchars(date('j F Y', strtotime($bd['blocked_date']))) ?></strong></td>
          <td class="text-muted"><?= htmlspecialchars(date('l', strtotime($bd['blocked_date']))) ?></td>
          <td><?= $bd['reason'] ? htmlspecialchars($bd['reason']) : '<span class="text-muted">—</span>' ?></td>
          <td class="text-muted" style="font-size:0.8rem;">
            <?= htmlspecialchars(date('j M Y', strtotime($bd['created_at'] ?? $bd['blocked_date']))) ?>
          </td>
          <td>
            <form method="POST" action="/manage/blocked-dates.php"
                  onsubmit="return confirm('Remove block for <?= htmlspecialchars(date('j F Y', strtotime($bd['blocked_date']))) ?>?');">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
              <input type="hidden" name="action"     value="delete">
              <input type="hidden" name="id"         value="<?= (int) $bd['id'] ?>">
              <button type="submit" class="admin-btn admin-btn-sm admin-btn-danger">Remove</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/admin-footer.php'; ?>
