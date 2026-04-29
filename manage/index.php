<?php
/**
 * Admin Login — The Laser Room Stratford
 */

require_once __DIR__ . '/auth.php';

// Already logged in — go straight to dashboard
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: /manage/dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        // Rate-limiting: track failed attempts in session
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts']  = 0;
            $_SESSION['login_locked_until'] = 0;
        }

        if (time() < (int) $_SESSION['login_locked_until']) {
            $remaining = (int) $_SESSION['login_locked_until'] - time();
            $error = 'Too many failed attempts. Please wait ' . ceil($remaining / 60) . ' minute(s) before trying again.';
        } else {
            $password = $_POST['password'] ?? '';

            try {
                $pdo  = get_admin_db();
                $stmt = $pdo->prepare("SELECT setting_value FROM admin_settings WHERE setting_key = 'admin_password_hash' LIMIT 1");
                $stmt->execute();
                $hash = $stmt->fetchColumn();

                if ($hash && password_verify($password, $hash)) {
                    // Successful login — reset counters and start session
                    $_SESSION['login_attempts']     = 0;
                    $_SESSION['login_locked_until'] = 0;
                    $_SESSION['admin_logged_in']    = true;
                    $_SESSION['created']            = time();
                    session_regenerate_id(true);
                    header('Location: /manage/dashboard.php');
                    exit;
                } else {
                    $_SESSION['login_attempts']++;
                    if ($_SESSION['login_attempts'] >= 5) {
                        $_SESSION['login_locked_until'] = time() + 900; // 15 minutes
                        $error = 'Too many failed attempts. Account locked for 15 minutes.';
                    } else {
                        $remaining_attempts = 5 - $_SESSION['login_attempts'];
                        $error = 'Incorrect password. ' . $remaining_attempts . ' attempt(s) remaining.';
                    }
                }
            } catch (PDOException $e) {
                error_log('[TLR Admin] Login DB error: ' . $e->getMessage());
                $error = 'A database error occurred. Please try again.';
            }
        }
    }
}

$csrf = csrf_token();
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — The Laser Room Stratford</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap">
  <style>
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --brand-violet: #c084fc;
      --brand-teal:   #38bdf8;
      --brand-gold:   #fbbf24;
      --bg-primary:   #0a0a0f;
      --bg-secondary: #0f0f1a;
      --bg-card:      rgba(255, 255, 255, 0.04);
      --text-primary: #f8f8ff;
      --text-secondary: #a8a8c0;
      --border:       rgba(255, 255, 255, 0.08);
      --border-hover: rgba(192, 132, 252, 0.4);
    }

    body {
      background: var(--bg-primary);
      color: var(--text-primary);
      font-family: 'DM Sans', system-ui, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .login-wrap {
      width: 100%;
      max-width: 400px;
    }

    .login-logo {
      text-align: center;
      margin-bottom: 2rem;
    }

    .login-logo h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.8rem;
      font-weight: 700;
      background: linear-gradient(135deg, #c084fc, #38bdf8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: 0.02em;
    }

    .login-logo p {
      color: var(--text-secondary);
      font-size: 0.875rem;
      margin-top: 0.35rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .login-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 2rem;
      backdrop-filter: blur(12px);
    }

    .login-card label {
      display: block;
      font-size: 0.8125rem;
      font-weight: 500;
      color: var(--text-secondary);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.5rem;
    }

    .login-card input[type="password"] {
      width: 100%;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text-primary);
      font-family: inherit;
      font-size: 1rem;
      padding: 0.75rem 1rem;
      transition: border-color 0.2s ease;
      outline: none;
    }

    .login-card input[type="password"]:focus {
      border-color: var(--brand-violet);
    }

    .login-btn {
      width: 100%;
      margin-top: 1.5rem;
      padding: 0.875rem 1rem;
      background: linear-gradient(135deg, #c084fc, #818cf8);
      color: #fff;
      font-family: inherit;
      font-size: 0.9375rem;
      font-weight: 600;
      border: none;
      border-radius: 100px;
      cursor: pointer;
      letter-spacing: 0.04em;
      transition: opacity 0.2s ease, transform 0.15s ease;
    }

    .login-btn:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .login-btn:active {
      transform: translateY(0);
    }

    .alert {
      border-radius: 10px;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      margin-bottom: 1.25rem;
    }

    .alert-error {
      background: rgba(248, 113, 113, 0.12);
      border: 1px solid rgba(248, 113, 113, 0.3);
      color: #fca5a5;
    }

    .login-footer {
      text-align: center;
      margin-top: 1.5rem;
    }

    .login-footer a {
      color: var(--text-secondary);
      font-size: 0.8125rem;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .login-footer a:hover {
      color: var(--brand-violet);
    }
  </style>
</head>
<body>
  <div class="login-wrap">

    <div class="login-logo">
      <h1>The Laser Room</h1>
      <p>Admin Panel</p>
    </div>

    <div class="login-card">
      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/manage/index.php" autocomplete="off" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <div>
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            autofocus
          >
        </div>

        <button type="submit" class="login-btn">Sign In</button>
      </form>
    </div>

    <div class="login-footer">
      <a href="/">← Back to The Laser Room</a>
    </div>

  </div>
</body>
</html>
