<?php
/**
 * account.php — Client account & booking history.
 */

require_once __DIR__ . '/auth.php';
require_client_login('/client/account.php');

$client = get_client();
$pdo    = get_db();

// ── Stats ─────────────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings WHERE client_id = ? AND status = 'confirmed'"
);
$stmt->execute([$client['id']]);
$total_confirmed = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings WHERE client_id = ? AND status != 'cancelled'"
);
$stmt->execute([$client['id']]);
$total_all = (int) $stmt->fetchColumn();

// Next upcoming confirmed appointment
$stmt = $pdo->prepare(
    "SELECT * FROM bookings
     WHERE client_id = ? AND status = 'confirmed' AND appointment_date >= CURRENT_DATE
     ORDER BY appointment_date ASC, appointment_time ASC
     LIMIT 1"
);
$stmt->execute([$client['id']]);
$next_appt = $stmt->fetch();

// ── All bookings ──────────────────────────────────────────────────────────────
$stmt = $pdo->prepare(
    "SELECT * FROM bookings WHERE client_id = ?
     ORDER BY appointment_date DESC, appointment_time DESC"
);
$stmt->execute([$client['id']]);
$bookings = $stmt->fetchAll();

$just_registered = !empty($_GET['registered']);
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account | The Laser Room Stratford</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="https://www.thelaserroomstratford.co.uk/client/account.php">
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
      <div class="nav-cta" style="display:flex;gap:0.5rem;align-items:center;">
        <a href="/client/logout.php" class="btn-secondary btn-sm" style="font-size:0.8rem;padding:0.4rem 0.85rem;">
          Sign Out
        </a>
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
        <li><a href="/client/logout.php" class="nav-link" style="color:var(--brand-violet);">Sign Out</a></li>
      </ul>
      <a href="/booking.php" class="btn-primary rainbow-glow magnetic mt-4">Book Now</a>
    </div>
  </nav>

  <main id="main-content">

    <!-- Compact hero -->
    <section class="page-hero" style="min-height:30vh;" aria-label="My account">
      <div class="hero-beams" aria-hidden="true"></div>
      <div class="page-hero-content">
        <span class="hero-eyebrow">Client Area</span>
        <h1>Welcome, <span class="text-gradient"><?= htmlspecialchars($client['first_name']) ?></span></h1>
      </div>
    </section>

    <div class="container" style="padding-block:2rem 4rem;">

      <?php if ($just_registered): ?>
      <div class="ca-alert ca-alert-success" role="alert" style="margin-bottom:1.5rem;">
        <strong>Account created!</strong> Welcome to The Laser Room Stratford. You can now book appointments and track your treatment history here.
      </div>
      <?php endif; ?>

      <!-- Account info card -->
      <div class="ca-account-info">
        <div class="ca-account-detail">
          <span class="ca-account-label">Name</span>
          <span class="ca-account-value"><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?></span>
        </div>
        <div class="ca-account-detail">
          <span class="ca-account-label">Email</span>
          <span class="ca-account-value"><?= htmlspecialchars($client['email']) ?></span>
        </div>
        <div class="ca-account-detail">
          <span class="ca-account-label">Phone</span>
          <span class="ca-account-value"><?= htmlspecialchars($client['phone']) ?></span>
        </div>
      </div>

      <!-- Stats -->
      <div class="ca-stats">
        <div class="ca-stat-card">
          <div class="ca-stat-number"><?= $total_confirmed ?></div>
          <div class="ca-stat-label">Confirmed</div>
        </div>
        <div class="ca-stat-card">
          <div class="ca-stat-number"><?= $total_all ?></div>
          <div class="ca-stat-label">Total Bookings</div>
        </div>
        <?php if ($next_appt): ?>
        <div class="ca-stat-card ca-stat-highlight">
          <div class="ca-stat-label" style="margin-bottom:0.4rem;">Next Appointment</div>
          <div style="font-size:0.95rem;font-weight:600;color:var(--brand-violet,#c084fc);">
            <?= htmlspecialchars(date('D j M Y', strtotime($next_appt['appointment_date']))) ?>
          </div>
          <div style="font-size:0.85rem;color:var(--text-secondary,#a8a8c0);">
            at <?= htmlspecialchars(date('g:ia', strtotime($next_appt['appointment_time']))) ?>
            &mdash; <?= (int) $next_appt['duration'] ?> min
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Book CTA -->
      <div style="margin-bottom:2rem;">
        <a href="/booking.php" class="btn-primary rainbow-glow magnetic" style="display:inline-flex;align-items:center;gap:0.5rem;">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Book Another Treatment
        </a>
      </div>

      <!-- Booking history -->
      <div class="ca-section-title">Treatment History</div>

      <?php if (empty($bookings)): ?>
      <div class="ca-empty">
        <p>No bookings yet.</p>
        <p style="font-size:0.9rem;">When you book a treatment your appointments will appear here.</p>
        <a href="/booking.php" class="btn-primary rainbow-glow magnetic" style="margin-top:1.25rem;display:inline-flex;">Book Your First Treatment</a>
      </div>

      <?php else: ?>
      <div class="ca-table-wrap">
        <table class="ca-table">
          <thead>
            <tr>
              <th>Booking Ref</th>
              <th>Date</th>
              <th>Time</th>
              <th>Duration</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr>
              <td>
                <span class="ca-ref"><?= htmlspecialchars($b['booking_ref']) ?></span>
              </td>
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

      <p style="margin-top:1.5rem;font-size:0.85rem;color:var(--text-secondary,#a8a8c0);">
        To reschedule or cancel an appointment please
        <a href="/contact.html" style="color:var(--brand-violet,#c084fc);">contact us</a> or call
        <a href="tel:07301123434" style="color:var(--brand-violet,#c084fc);">07301 123434</a>.
      </p>

    </div>

  </main>

  <!-- Full footer -->
  <footer class="footer" aria-label="Site footer">
    <div class="container">
      <div class="footer-grid grid-4" style="padding-bottom:clamp(2.5rem,6vw,4rem);">

        <div class="footer-brand">
          <a href="/index.html" class="nav-logo" aria-label="The Laser Room Stratford — Home">
            The Laser Room<span>Stratford</span>
          </a>
          <p style="margin-top:1rem;">Premium medical-grade laser treatments in the heart of Stratford-upon-Avon. FDA-approved technology. Free consultation for every new client.</p>
        </div>

        <div>
          <h4 class="footer-col-title">Quick Links</h4>
          <nav aria-label="Footer quick links"><ul class="footer-links" role="list">
            <li><a href="/index.html"      class="footer-link">Home</a></li>
            <li><a href="/treatments.html" class="footer-link">Treatments</a></li>
            <li><a href="/prices.html"     class="footer-link">Prices</a></li>
            <li><a href="/about.html"      class="footer-link">About Us</a></li>
            <li><a href="/faq.html"        class="footer-link">FAQ</a></li>
            <li><a href="/contact.html"    class="footer-link">Contact</a></li>
          </ul></nav>
        </div>

        <div>
          <h4 class="footer-col-title">Treatments</h4>
          <nav aria-label="Footer treatment links"><ul class="footer-links" role="list">
            <li><a href="/laser-hair-removal.html"       class="footer-link">Laser Hair Removal</a></li>
            <li><a href="/laser-tattoo-removal.html"     class="footer-link">Laser Tattoo Removal</a></li>
            <li><a href="/dermaplane-microneedling.html" class="footer-link">Dermaplane &amp; Microneedling</a></li>
            <li><a href="/carbon-laser-facial.html"      class="footer-link">Carbon Laser Facial</a></li>
            <li><a href="/seven-in-one-facial.html"      class="footer-link">7-in-1 Facial</a></li>
          </ul></nav>
        </div>

        <div>
          <h4 class="footer-col-title">Contact Us</h4>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.84a16 16 0 0 0 6.08 6.08l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <a href="tel:07301123434">07301 123434</a>
          </div>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <a href="mailto:info@thelaserroomstratford.co.uk">info@thelaserroomstratford.co.uk</a>
          </div>
        </div>

      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-inner">
          <p class="footer-copyright">&copy; <?= date('Y') ?> The Laser Room Stratford. All rights reserved.</p>
          <nav class="footer-legal-links" aria-label="Legal links">
            <a href="/privacy.html">Privacy Policy</a>
            <a href="/terms.html">Terms &amp; Conditions</a>
          </nav>
        </div>
      </div>
    </div>
  </footer>

  <script src="/assets/js/main.js" defer></script>

</body>
</html>
