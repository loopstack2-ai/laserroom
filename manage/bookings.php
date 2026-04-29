<?php
/**
 * Bookings — The Laser Room Stratford Admin
 */

require_once __DIR__ . '/auth.php';
require_admin();

$page_title  = 'Bookings';
$active_page = 'bookings';

$pdo    = get_admin_db();
$csrf   = csrf_token();
$notice = '';
$error  = '';

// ── Handle cancel action ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token. Please try again.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("
                UPDATE bookings
                SET status = 'cancelled', cancelled_reason = 'Cancelled by admin'
                WHERE id = ? AND status != 'cancelled'
            ");
            $stmt->execute([$id]);
            if ($stmt->rowCount()) {
                $notice = 'Booking cancelled successfully.';
            } else {
                $error = 'Could not cancel booking (already cancelled or not found).';
            }
        }
    }
}

// ── Filters ────────────────────────────────────────────────────────────────
$allowed_statuses = ['', 'confirmed', 'pending', 'cancelled'];
$filter_status    = in_array($_GET['status'] ?? '', $allowed_statuses, true) ? ($_GET['status'] ?? '') : '';
$filter_from      = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['from'] ?? '') ? $_GET['from'] : '';
$filter_to        = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['to'] ?? '')   ? $_GET['to']   : '';
$filter_search    = trim(substr($_GET['q'] ?? '', 0, 100));

$per_page = 20;
$page     = max(1, (int) ($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;

// ── Build query ────────────────────────────────────────────────────────────
$where  = [];
$params = [];

if ($filter_status !== '') {
    $where[]  = "status = ?";
    $params[] = $filter_status;
}
if ($filter_from !== '') {
    $where[]  = "appointment_date >= ?";
    $params[] = $filter_from;
}
if ($filter_to !== '') {
    $where[]  = "appointment_date <= ?";
    $params[] = $filter_to;
}
if ($filter_search !== '') {
    $where[]  = "(name ILIKE ? OR email ILIKE ? OR booking_ref ILIKE ?)";
    $like     = '%' . $filter_search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Total count
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings $where_sql");
$count_stmt->execute($params);
$total_rows  = (int) $count_stmt->fetchColumn();
$total_pages = max(1, (int) ceil($total_rows / $per_page));
$page        = min($page, $total_pages);
$offset      = ($page - 1) * $per_page;

// Rows
$rows_stmt = $pdo->prepare("
    SELECT * FROM bookings
    $where_sql
    ORDER BY appointment_date DESC, appointment_time DESC
    LIMIT $per_page OFFSET $offset
");
$rows_stmt->execute($params);
$bookings = $rows_stmt->fetchAll();

// Build query string for pagination links (preserve filters)
function filter_qs(array $overrides = []): string {
    $params = array_merge([
        'status' => $_GET['status'] ?? '',
        'from'   => $_GET['from']   ?? '',
        'to'     => $_GET['to']     ?? '',
        'q'      => $_GET['q']      ?? '',
        'page'   => $_GET['page']   ?? 1,
    ], $overrides);
    return '?' . http_build_query(array_filter($params, fn($v) => $v !== '' && $v !== null));
}

require __DIR__ . '/admin-header.php';
?>

<div class="page-header">
  <h1>Bookings</h1>
  <p><?= number_format($total_rows) ?> booking<?= $total_rows !== 1 ? 's' : '' ?> found</p>
</div>

<?php if ($notice): ?>
  <div class="alert alert-success"><?= htmlspecialchars($notice) ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Filters -->
<div class="admin-card mb-3">
  <form method="GET" action="/manage/bookings.php" class="admin-form">
    <div class="form-row" style="grid-template-columns: 1fr 1fr 1fr 1fr;">
      <div class="form-group">
        <label for="filter-status">Status</label>
        <select id="filter-status" name="status">
          <option value="">All statuses</option>
          <option value="confirmed"  <?= $filter_status === 'confirmed'  ? 'selected' : '' ?>>Confirmed</option>
          <option value="pending"    <?= $filter_status === 'pending'    ? 'selected' : '' ?>>Pending</option>
          <option value="cancelled"  <?= $filter_status === 'cancelled'  ? 'selected' : '' ?>>Cancelled</option>
        </select>
      </div>
      <div class="form-group">
        <label for="filter-from">From date</label>
        <input type="date" id="filter-from" name="from" value="<?= htmlspecialchars($filter_from) ?>">
      </div>
      <div class="form-group">
        <label for="filter-to">To date</label>
        <input type="date" id="filter-to" name="to" value="<?= htmlspecialchars($filter_to) ?>">
      </div>
      <div class="form-group">
        <label for="filter-q">Search name / email</label>
        <input type="search" id="filter-q" name="q" value="<?= htmlspecialchars($filter_search) ?>" placeholder="Name, email or ref…">
      </div>
    </div>
    <div style="display:flex; gap:0.75rem;">
      <button type="submit" class="admin-btn admin-btn-sm">Apply Filters</button>
      <a href="/manage/bookings.php" class="admin-btn admin-btn-sm admin-btn-secondary">Clear</a>
    </div>
  </form>
</div>

<!-- Bookings table -->
<div class="admin-card" style="padding:0;">
  <?php if (empty($bookings)): ?>
    <p class="text-muted" style="padding:1.5rem;">No bookings match your filters.</p>
  <?php else: ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Ref</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Time</th>
          <th>Duration</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bookings as $b): ?>
        <tr>
          <td>
            <span style="font-family:monospace; font-size:0.8rem; color:var(--brand-violet);">
              <?= htmlspecialchars($b['booking_ref']) ?>
            </span>
          </td>
          <td><?= htmlspecialchars($b['name']) ?></td>
          <td>
            <a href="mailto:<?= htmlspecialchars($b['email']) ?>" style="color:var(--brand-teal); font-size:0.875rem;">
              <?= htmlspecialchars($b['email']) ?>
            </a>
          </td>
          <td><?= htmlspecialchars($b['phone'] ?? '—') ?></td>
          <td><?= htmlspecialchars(date('j M Y', strtotime($b['appointment_date']))) ?></td>
          <td><?= htmlspecialchars(date('g:ia', strtotime($b['appointment_time']))) ?></td>
          <td><?= (int) $b['duration'] ?> min</td>
          <td>
            <span class="status-badge status-<?= htmlspecialchars($b['status']) ?>">
              <?= htmlspecialchars($b['status']) ?>
            </span>
          </td>
          <td>
            <div class="actions-cell">
              <?php if ($b['status'] !== 'cancelled'): ?>
              <form method="POST" action="/manage/bookings.php<?= filter_qs(['page' => $page]) ?>"
                    onsubmit="return confirm('Cancel this booking for <?= htmlspecialchars(addslashes($b['name'])) ?>?');"
                    style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <input type="hidden" name="action"     value="cancel">
                <input type="hidden" name="id"         value="<?= (int) $b['id'] ?>">
                <button type="submit" class="admin-btn admin-btn-sm admin-btn-danger">Cancel</button>
              </form>
              <?php else: ?>
                <span class="text-muted" style="font-size:0.8rem;">—</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<div class="pagination">
  <?php if ($page > 1): ?>
    <a href="<?= filter_qs(['page' => $page - 1]) ?>" class="page-link">‹</a>
  <?php endif; ?>

  <?php
  $start = max(1, $page - 2);
  $end   = min($total_pages, $page + 2);
  if ($start > 1): ?>
    <a href="<?= filter_qs(['page' => 1]) ?>" class="page-link">1</a>
    <?php if ($start > 2): ?><span class="text-muted" style="padding:0 0.25rem;">…</span><?php endif; ?>
  <?php endif; ?>

  <?php for ($i = $start; $i <= $end; $i++): ?>
    <a href="<?= filter_qs(['page' => $i]) ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
  <?php endfor; ?>

  <?php if ($end < $total_pages): ?>
    <?php if ($end < $total_pages - 1): ?><span class="text-muted" style="padding:0 0.25rem;">…</span><?php endif; ?>
    <a href="<?= filter_qs(['page' => $total_pages]) ?>" class="page-link"><?= $total_pages ?></a>
  <?php endif; ?>

  <?php if ($page < $total_pages): ?>
    <a href="<?= filter_qs(['page' => $page + 1]) ?>" class="page-link">›</a>
  <?php endif; ?>

  <span class="text-muted" style="font-size:0.8125rem; margin-left:0.5rem;">
    Page <?= $page ?> of <?= $total_pages ?>
  </span>
</div>
<?php endif; ?>

<?php require __DIR__ . '/admin-footer.php'; ?>
