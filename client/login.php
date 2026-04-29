<?php
/**
 * login.php — Client sign-in page.
 */

require_once __DIR__ . '/auth.php';
start_client_session();

// Already signed in → skip to account (or requested page)
if (client_logged_in()) {
    $next = trim($_GET['next'] ?? '');
    header('Location: ' . (($next && preg_match('#^/#', $next)) ? $next : '/client/account.php'));
    exit;
}

$error = '';
$next  = trim($_GET['next'] ?? '');
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_client_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $email_raw = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';
        $email_val = $email_raw;

        if (!$email_raw || !$password) {
            $error = 'Please enter your email address and password.';
        } elseif (!filter_var($email_raw, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $email = mb_strtolower($email_raw);
            $pdo   = get_db();
            $stmt  = $pdo->prepare(
                "SELECT id, first_name, last_name, email, phone, password_hash
                 FROM clients WHERE lower(email) = ? LIMIT 1"
            );
            $stmt->execute([$email]);
            $row = $stmt->fetch();

            if (!$row || !password_verify($password, $row['password_hash'])) {
                $error = 'Incorrect email address or password.';
            } else {
                login_client($row);
                $redirect = ($next && preg_match('#^/#', $next)) ? $next : '/client/account.php';
                header('Location: ' . $redirect);
                exit;
            }
        }
    }
}

$csrf = client_csrf_token();
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In | The Laser Room Stratford</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="https://www.thelaserroomstratford.co.uk/client/login.php">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="/assets/css/booking-system.css">
</head>
<body>

  <!-- NAV -->
  <nav class="nav" aria-label="Main navigation">
    <div class="nav-inner">
      <div class="nav-logo-container rainbow-glow">
        <a href="/index.html" class="nav-logo" aria-label="The Laser Room Stratford — Home">
          The Laser Room<span>Stratford</span>
        </a>
      </div>
      <ul class="nav-links" role="list">
        <li><a href="/index.html"      class="nav-link">Home</a></li>
        <li><a href="/treatments.html" class="nav-link">Treatments</a></li>
        <li><a href="/prices.html"     class="nav-link">Prices</a></li>
        <li><a href="/about.html"      class="nav-link">About</a></li>
        <li><a href="/faq.html"        class="nav-link">FAQ</a></li>
        <li><a href="/contact.html"    class="nav-link">Contact</a></li>
      </ul>
      <div class="nav-cta">
        <a href="/booking.php" class="btn-primary btn-sm rainbow-glow magnetic" style="background:var(--brand-violet);color:#fff;">Book Now</a>
      </div>
      <button class="nav-hamburger" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-nav">
        <span></span><span></span><span></span>
      </button>
    </div>
    <div class="nav-mobile" id="mobile-nav" role="dialog" aria-label="Mobile navigation">
      <ul role="list">
        <li><a href="/index.html"      class="nav-link">Home</a></li>
        <li><a href="/treatments.html" class="nav-link">Treatments</a></li>
        <li><a href="/prices.html"     class="nav-link">Prices</a></li>
        <li><a href="/about.html"      class="nav-link">About</a></li>
        <li><a href="/faq.html"        class="nav-link">FAQ</a></li>
        <li><a href="/contact.html"    class="nav-link">Contact</a></li>
        <li><a href="/client/register.php" class="nav-link">Register</a></li>
      </ul>
      <a href="/booking.php" class="btn-primary rainbow-glow magnetic mt-4">Book Now</a>
    </div>
  </nav>

  <main id="main-content">

    <!-- Compact hero -->
    <section class="page-hero" style="min-height:28vh;" aria-label="Sign in">
      <div class="hero-beams" aria-hidden="true"></div>
      <div class="page-hero-content">
        <span class="hero-eyebrow">Client Area</span>
        <h1>Sign <span class="text-gradient">In</span></h1>
      </div>
    </section>

    <!-- Login card -->
    <div class="container" style="padding-block:2.5rem 4rem;">
      <div class="ca-card">

        <?php if ($error): ?>
        <div class="ca-alert ca-alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/client/login.php<?= $next ? '?next=' . urlencode($next) : '' ?>" novalidate class="ca-form">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

          <div class="ca-field">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" required autocomplete="email"
              placeholder="jane@example.com"
              value="<?= htmlspecialchars($email_val) ?>">
          </div>

          <div class="ca-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
              placeholder="Your password">
          </div>

          <button type="submit" class="btn-primary rainbow-glow" style="width:100%;justify-content:center;">
            Sign In
          </button>
        </form>

        <div class="ca-alt-link">
          Don't have an account?
          <a href="/client/register.php<?= $next ? '?next=' . urlencode($next) : '' ?>">Create one — it's free</a>
        </div>

      </div>
    </div>

  </main>

  <!-- Minimal footer -->
  <footer class="footer-bottom">
    <div class="container">
      <div class="footer-bottom-inner">
        <p class="footer-copyright">&copy; <?= date('Y') ?> The Laser Room Stratford. All rights reserved.</p>
        <nav class="footer-legal-links" aria-label="Legal links">
          <a href="/privacy.html">Privacy Policy</a>
          <a href="/terms.html">Terms &amp; Conditions</a>
        </nav>
      </div>
    </div>
  </footer>

  <script src="/assets/js/main.js" defer></script>

</body>
</html>
