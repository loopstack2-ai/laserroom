<?php
/**
 * Change Password — The Laser Room Stratford Admin
 */

require_once __DIR__ . '/auth.php';
require_admin();

$page_title  = 'Change Password';
$active_page = 'change-password';

$pdo    = get_admin_db();
$csrf   = csrf_token();
$notice = '';
$errors = [];

// ── Handle POST ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request token. Please refresh and try again.';
    } else {
        $current_password = $_POST['current_password'] ?? '';
        $new_password     = $_POST['new_password']     ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Fetch current hash
        $stmt = $pdo->prepare("SELECT setting_value FROM admin_settings WHERE setting_key = 'admin_password_hash' LIMIT 1");
        $stmt->execute();
        $current_hash = $stmt->fetchColumn();

        // Validate
        if (!$current_hash || !password_verify($current_password, $current_hash)) {
            $errors[] = 'Current password is incorrect.';
        }

        if (strlen($new_password) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        }

        if ($new_password !== $confirm_password) {
            $errors[] = 'New passwords do not match.';
        }

        if ($new_password === $current_password) {
            $errors[] = 'New password must be different from the current password.';
        }

        if (empty($errors)) {
            $new_hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 12]);

            $update = $pdo->prepare("
                UPDATE admin_settings
                SET setting_value = ?
                WHERE setting_key = 'admin_password_hash'
            ");
            $update->execute([$new_hash]);

            $notice = 'Password changed successfully.';

            // Rotate CSRF token after sensitive action
            unset($_SESSION['csrf_token']);
            $csrf = csrf_token();
        }
    }
}

require __DIR__ . '/admin-header.php';
?>

<div class="page-header">
  <h1>Change Password</h1>
  <p>Update your admin panel password.</p>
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

<div class="admin-card" style="max-width:480px;">
  <form method="POST" action="/manage/change-password.php" class="admin-form" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <div class="form-group">
      <label for="current_password">Current Password</label>
      <input
        type="password"
        id="current_password"
        name="current_password"
        required
        autocomplete="current-password"
      >
    </div>

    <div class="form-group">
      <label for="new_password">New Password</label>
      <input
        type="password"
        id="new_password"
        name="new_password"
        required
        minlength="8"
        autocomplete="new-password"
      >
      <span class="text-muted" style="font-size:0.8rem; margin-top:0.25rem;">Minimum 8 characters</span>
    </div>

    <div class="form-group">
      <label for="confirm_password">Confirm New Password</label>
      <input
        type="password"
        id="confirm_password"
        name="confirm_password"
        required
        minlength="8"
        autocomplete="new-password"
      >
    </div>

    <div>
      <button type="submit" class="admin-btn">Update Password</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/admin-footer.php'; ?>
