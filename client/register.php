<?php
/**
 * register.php — New client registration.
 */

require_once __DIR__ . '/auth.php';
start_client_session();

// Already signed in → account page
if (client_logged_in()) {
    header('Location: /client/account.php');
    exit;
}

$error  = '';
$next   = trim($_GET['next'] ?? '');
$fields = [
    'first_name' => '',
    'last_name'  => '',
    'email'      => '',
    'phone'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_client_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $fields['first_name'] = trim($_POST['first_name'] ?? '');
        $fields['last_name']  = trim($_POST['last_name']  ?? '');
        $fields['email']      = trim($_POST['email']      ?? '');
        $fields['phone']      = trim($_POST['phone']      ?? '');
        $password             = $_POST['password']  ?? '';
        $confirm              = $_POST['confirm']   ?? '';

        // Validation
        if (mb_strlen($fields['first_name']) < 2 || mb_strlen($fields['first_name']) > 50) {
            $error = 'First name must be 2–50 characters.';
        } elseif (mb_strlen($fields['last_name']) < 2 || mb_strlen($fields['last_name']) > 50) {
            $error = 'Last name must be 2–50 characters.';
        } elseif (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (!preg_match('/^[\d\s\+\-\(\)\.]{7,30}$/', $fields['phone'])) {
            $error = 'Please enter a valid phone number.';
        } elseif (mb_strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $email = mb_strtolower($fields['email']);
            $pdo   = get_db();

            // Check if email already registered
            $stmt = $pdo->prepare("SELECT id FROM clients WHERE lower(email) = ? LIMIT 1");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'An account with that email address already exists. '
                       . '<a href="/client/login.php" style="color:var(--brand-violet);">Sign in</a> instead?';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

                $stmt = $pdo->prepare(
                    "INSERT INTO clients (first_name, last_name, email, phone, password_hash)
                     VALUES (?, ?, ?, ?, ?)
                     RETURNING id, first_name, last_name, email, phone, password_hash"
                );
                $stmt->execute([
                    $fields['first_name'],
                    $fields['last_name'],
                    $email,
                    $fields['phone'],
                    $hash,
                ]);
                $row = $stmt->fetch();

                login_client($row);

                // Send to account page (or booking if coming from there)
                $redirect = ($next && preg_match('#^/#', $next)) ? $next : '/client/account.php?registered=1';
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
  <title>Create Account | The Laser Room Stratford</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="https://www.thelaserroomstratford.co.uk/client/register.php">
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
        <li><a href="/client/login.php" class="nav-link">Sign In</a></li>
      </ul>
      <a href="/booking.php" class="btn-primary rainbow-glow magnetic mt-4">Book Now</a>
    </div>
  </nav>

  <main id="main-content">

    <!-- Compact hero -->
    <section class="page-hero" style="min-height:28vh;" aria-label="Create account">
      <div class="hero-beams" aria-hidden="true"></div>
      <div class="page-hero-content">
        <span class="hero-eyebrow">Client Area</span>
        <h1>Create an <span class="text-gradient">Account</span></h1>
      </div>
    </section>

    <!-- Registration card -->
    <div class="container" style="padding-block:2.5rem 4rem;">
      <div class="ca-card">

        <?php if ($error): ?>
        <div class="ca-alert ca-alert-error" role="alert"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="/client/register.php<?= $next ? '?next=' . urlencode($next) : '' ?>" novalidate class="ca-form">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

          <div class="ca-field-row">
            <div class="ca-field">
              <label for="first_name">First name <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
              <input type="text" id="first_name" name="first_name" required autocomplete="given-name"
                placeholder="Jane"
                value="<?= htmlspecialchars($fields['first_name']) ?>">
            </div>
            <div class="ca-field">
              <label for="last_name">Last name <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
              <input type="text" id="last_name" name="last_name" required autocomplete="family-name"
                placeholder="Smith"
                value="<?= htmlspecialchars($fields['last_name']) ?>">
            </div>
          </div>

          <div class="ca-field">
            <label for="email">Email address <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
            <input type="email" id="email" name="email" required autocomplete="email"
              placeholder="jane@example.com"
              value="<?= htmlspecialchars($fields['email']) ?>">
          </div>

          <div class="ca-field">
            <label for="phone">Phone number <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
            <input type="tel" id="phone" name="phone" required autocomplete="tel"
              placeholder="07700 900000"
              value="<?= htmlspecialchars($fields['phone']) ?>">
          </div>

          <div class="ca-field-row">
            <div class="ca-field">
              <label for="password">Password <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
              <input type="password" id="password" name="password" required autocomplete="new-password"
                placeholder="At least 8 characters">
              <span class="ca-field-hint">Minimum 8 characters</span>
            </div>
            <div class="ca-field">
              <label for="confirm">Confirm password <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
              <input type="password" id="confirm" name="confirm" required autocomplete="new-password"
                placeholder="Repeat password">
            </div>
          </div>

          <p style="font-size:0.82rem;color:var(--text-secondary,#a8a8c0);line-height:1.5;margin-top:0.25rem;">
            By registering you agree to our <a href="/privacy.html" style="color:var(--brand-violet);">Privacy Policy</a> and
            <a href="/terms.html" style="color:var(--brand-violet);">Terms &amp; Conditions</a>.
          </p>

          <button type="submit" class="btn-primary rainbow-glow" style="width:100%;justify-content:center;margin-top:0.5rem;">
            Create Account
          </button>
        </form>

        <div class="ca-alt-link">
          Already have an account?
          <a href="/client/login.php<?= $next ? '?next=' . urlencode($next) : '' ?>">Sign in</a>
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
