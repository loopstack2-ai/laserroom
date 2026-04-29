<?php
require_once __DIR__ . '/client/auth.php';
start_client_session();
$client_logged_in = client_logged_in();
$client           = $client_logged_in ? get_client() : null;
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Book an Appointment | The Laser Room Stratford</title>
  <meta name="description" content="Book your laser treatment appointment at The Laser Room Stratford. Secure your slot with a £25 deposit. Free consultation available.">

  <link rel="canonical" href="https://www.thelaserroomstratford.co.uk/booking.php">

  <meta property="og:title" content="Book an Appointment | The Laser Room Stratford">
  <meta property="og:description" content="Book your laser treatment appointment online. Secure your slot with a £25 transferable deposit.">
  <meta property="og:url" content="https://www.thelaserroomstratford.co.uk/booking.php">
  <meta property="og:type" content="website">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/booking-system.css">
</head>
<body>

  <!-- NAV -->
  <nav class="nav" aria-label="Main navigation">
    <div class="nav-inner">
      <div class="nav-logo-container rainbow-glow">
        <a href="index.html" class="nav-logo" aria-label="The Laser Room Stratford — Home">
          The Laser Room<span>Stratford</span>
        </a>
      </div>
      <ul class="nav-links" role="list">
        <li><a href="index.html" class="nav-link">Home</a></li>
        <li><a href="treatments.html" class="nav-link">Treatments</a></li>
        <li><a href="prices.html" class="nav-link">Prices</a></li>
        <li><a href="about.html" class="nav-link">About</a></li>
        <li><a href="faq.html" class="nav-link">FAQ</a></li>
        <li><a href="contact.html" class="nav-link">Contact</a></li>
      </ul>
      <div class="nav-cta" style="display:flex;gap:0.5rem;align-items:center;">
        <?php if ($client_logged_in): ?>
        <a href="/client/account.php" class="btn-secondary btn-sm" style="font-size:0.8rem;padding:0.4rem 0.85rem;color:var(--brand-violet);">
          <?= htmlspecialchars($client['first_name']) ?>
        </a>
        <?php endif; ?>
        <a href="booking.php" class="btn-primary btn-sm rainbow-glow magnetic" aria-label="Book an appointment online" style="background:var(--brand-violet);color:#fff;">
          Book Now
        </a>
      </div>
      <button class="nav-hamburger" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-nav">
        <span></span><span></span><span></span>
      </button>
    </div>
    <div class="nav-mobile" id="mobile-nav" role="dialog" aria-label="Mobile navigation">
      <ul role="list">
        <li><a href="index.html" class="nav-link">Home</a></li>
        <li><a href="treatments.html" class="nav-link">Treatments</a></li>
        <li><a href="prices.html" class="nav-link">Prices</a></li>
        <li><a href="about.html" class="nav-link">About</a></li>
        <li><a href="faq.html" class="nav-link">FAQ</a></li>
        <li><a href="contact.html" class="nav-link">Contact</a></li>
      </ul>
      <a href="booking.php" class="btn-primary rainbow-glow magnetic mt-4">Book Now</a>
    </div>
  </nav>

  <main id="main-content">

    <!-- Compact hero -->
    <section class="page-hero" style="min-height:38vh;" aria-label="Book an appointment">
      <div class="hero-beams" aria-hidden="true"></div>
      <div class="page-hero-content">
        <span class="hero-eyebrow">Online Booking</span>
        <h1>Book a <span class="text-gradient">Treatment</span></h1>
        <p class="hero-subheading" style="max-width:520px;margin-inline:auto;">
          Secure your appointment with a <strong>£25.00 deposit</strong>.<br>
          Non-refundable but fully <strong>transferable</strong> to another date.
        </p>
      </div>
    </section>

    <!-- Deposit notice -->
    <div class="container" style="padding-top:1.75rem;">
      <div class="deposit-notice" role="note">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <div>
          <strong>£25.00 non-refundable deposit required to secure your slot.</strong>
          This deposit is fully transferable — if you need to reschedule, we'll move it to your new date at no charge. The remaining balance for your treatment is agreed separately at consultation.
        </div>
      </div>
    </div>

    <!-- Client account banner -->
    <?php if ($client_logged_in): ?>
    <div class="container" style="margin-top:0.75rem;">
      <div class="client-banner client-banner-in">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span>Signed in as <strong><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?></strong>. Your details have been pre-filled below.</span>
        <a href="/client/logout.php?next=/booking.php" class="client-banner-action">Sign out</a>
      </div>
    </div>
    <?php else: ?>
    <div class="container" style="margin-top:0.75rem;">
      <div class="client-banner client-banner-out">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
        <span>Have an account? <a href="/client/login.php?next=/booking.php" class="client-banner-action">Sign in</a> to pre-fill your details and track your bookings.
        <a href="/client/register.php?next=/booking.php" class="client-banner-action" style="margin-left:0.5rem;">Register</a> if you're new.</span>
      </div>
    </div>
    <?php endif; ?>

    <!-- Step indicator -->
    <div class="booking-steps container" id="booking-steps" aria-label="Booking progress">
      <div class="booking-step active" id="step-ind-1" data-step="1" aria-current="step">
        <span class="step-number">1</span>
        <span class="step-label">Duration</span>
      </div>
      <div class="booking-step-connector" id="conn-1-2"></div>
      <div class="booking-step" id="step-ind-2" data-step="2">
        <span class="step-number">2</span>
        <span class="step-label">Date &amp; Time</span>
      </div>
      <div class="booking-step-connector" id="conn-2-3"></div>
      <div class="booking-step" id="step-ind-3" data-step="3">
        <span class="step-number">3</span>
        <span class="step-label">Your Details</span>
      </div>
      <div class="booking-step-connector" id="conn-3-4"></div>
      <div class="booking-step" id="step-ind-4" data-step="4">
        <span class="step-number">4</span>
        <span class="step-label">Payment</span>
      </div>
    </div>

    <!-- ── STEP 1: Duration ─────────────────────────────────────────── -->
    <div class="booking-panel container" id="panel-1" data-reveal>
      <h2>How long is your appointment?</h2>
      <p style="color:var(--text-secondary);margin-bottom:1.75rem;">
        Not sure? <a href="contact.html" style="color:var(--brand-violet);">Contact us</a> and we'll advise on the right duration for your treatment.
      </p>

      <div class="duration-grid">

        <div class="duration-card" data-duration="15" tabindex="0" role="button" aria-pressed="false">
          <span class="duration-time">15</span>
          <span class="duration-label">minutes</span>
          <span class="duration-desc">Quick areas — upper lip, chin, underarms</span>
          <span class="duration-price">£25 deposit</span>
        </div>

        <div class="duration-card" data-duration="30" tabindex="0" role="button" aria-pressed="false">
          <span class="duration-time">30</span>
          <span class="duration-label">minutes</span>
          <span class="duration-desc">Medium areas — bikini, half legs, facial treatments</span>
          <span class="duration-price">£25 deposit</span>
        </div>

        <div class="duration-card" data-duration="45" tabindex="0" role="button" aria-pressed="false">
          <span class="duration-time">45</span>
          <span class="duration-label">minutes</span>
          <span class="duration-desc">Larger areas — full legs, back, chest, advanced facials</span>
          <span class="duration-price">£25 deposit</span>
        </div>

        <div class="duration-card" data-duration="60" tabindex="0" role="button" aria-pressed="false">
          <span class="duration-time">60</span>
          <span class="duration-label">minutes</span>
          <span class="duration-desc">Full sessions — multiple areas or full body treatments</span>
          <span class="duration-price">£25 deposit</span>
        </div>

      </div>

      <div style="text-align:right;margin-top:2rem;">
        <button class="btn-primary rainbow-glow" id="btn-next-1" disabled aria-disabled="true">
          Next: Choose Date &amp; Time
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;display:inline;vertical-align:middle;margin-left:0.4rem;"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </div>
    </div>

    <!-- ── STEP 2: Date & Time ──────────────────────────────────────── -->
    <div class="booking-panel container hidden" id="panel-2">
      <h2>Choose your date &amp; time</h2>
      <p style="color:var(--text-secondary);margin-bottom:1.75rem;">
        Showing availability for a <strong id="chosen-duration-display" style="color:var(--brand-violet);">—</strong> appointment.
      </p>

      <div class="cal-wrapper">
        <div class="cal-header">
          <button class="cal-arrow" id="cal-prev" aria-label="Previous month">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
          </button>
          <span class="cal-month-label" id="cal-month-label">Loading…</span>
          <button class="cal-arrow" id="cal-next" aria-label="Next month">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </div>

        <div class="cal-day-headers">
          <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
        </div>

        <div class="cal-grid" id="cal-grid" role="grid" aria-label="Calendar">
          <!-- Injected by JS -->
        </div>
      </div>

      <div class="slots-container" id="slots-container" hidden>
        <h3 class="slots-heading" id="slots-date-label">Available times</h3>
        <div class="slots-grid" id="slots-grid" role="list">
          <!-- Injected by JS -->
        </div>
        <p class="no-slots-msg hidden" id="no-slots-msg">No available slots on this date. Please choose another day.</p>
      </div>

      <div class="booking-nav-row">
        <button class="btn-secondary" id="btn-back-2">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;display:inline;vertical-align:middle;margin-right:0.4rem;"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          Back
        </button>
        <button class="btn-primary rainbow-glow" id="btn-next-2" disabled aria-disabled="true">
          Next: Your Details
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;display:inline;vertical-align:middle;margin-left:0.4rem;"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </div>
    </div>

    <!-- ── STEP 3: Details ──────────────────────────────────────────── -->
    <div class="booking-panel container hidden" id="panel-3">
      <h2>Your details</h2>

      <!-- Summary -->
      <div class="booking-summary" id="booking-summary" aria-label="Booking summary">
        <div class="booking-summary-row">
          <span>Duration</span>
          <strong id="sum-duration">—</strong>
        </div>
        <div class="booking-summary-row">
          <span>Date</span>
          <strong id="sum-date">—</strong>
        </div>
        <div class="booking-summary-row">
          <span>Time</span>
          <strong id="sum-time">—</strong>
        </div>
        <div class="booking-summary-row">
          <span>Deposit</span>
          <strong style="color:var(--brand-violet);">£25.00</strong>
        </div>
      </div>

      <form id="booking-form" novalidate style="margin-top:1.75rem;">

        <div class="form-field">
          <label for="b-name">Full name <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
          <input type="text" id="b-name" name="name" required autocomplete="name" placeholder="Jane Smith"
            value="<?= $client ? htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) : '' ?>">
        </div>

        <div class="form-field">
          <label for="b-email">Email address <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
          <input type="email" id="b-email" name="email" required autocomplete="email" placeholder="jane@example.com"
            value="<?= $client ? htmlspecialchars($client['email']) : '' ?>">
        </div>

        <div class="form-field">
          <label for="b-phone">Phone number <span aria-hidden="true" style="color:var(--brand-violet)">*</span></label>
          <input type="tel" id="b-phone" name="phone" required autocomplete="tel" placeholder="07700 900000"
            value="<?= $client ? htmlspecialchars($client['phone']) : '' ?>">
        </div>

        <div class="form-field">
          <label for="b-notes">Notes <span style="color:var(--text-secondary);font-size:0.85em;">(optional)</span></label>
          <textarea id="b-notes" name="notes" rows="3" placeholder="Anything you'd like us to know — skin type, concerns, previous treatments…"></textarea>
        </div>

        <!-- Honeypot — hidden from real users -->
        <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="deposit-notice" style="margin:1.75rem 0;">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <div>
            By proceeding you agree that the <strong>£25.00 deposit is non-refundable</strong> but fully <strong>transferable to another date</strong> if you reschedule. No hidden fees.
          </div>
        </div>

        <div id="booking-error" class="booking-error-msg hidden" role="alert"></div>

        <div class="booking-nav-row">
          <button type="button" class="btn-secondary" id="btn-back-3">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;display:inline;vertical-align:middle;margin-right:0.4rem;"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back
          </button>
          <button type="submit" class="btn-primary rainbow-glow magnetic" id="btn-submit">
            Pay £25.00 Deposit
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;display:inline;vertical-align:middle;margin-left:0.4rem;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          </button>
        </div>

      </form>
    </div>

    <!-- ── STEP 4: Redirecting ──────────────────────────────────────── -->
    <div class="booking-panel container hidden" id="panel-4">
      <div class="payment-redirect" aria-live="polite" aria-busy="true">
        <div class="payment-spinner" aria-hidden="true"></div>
        <h2>Redirecting to secure payment…</h2>
        <p>You'll be taken to Stripe's hosted checkout to pay your £25.00 deposit.</p>
        <p style="font-size:0.82rem;color:var(--text-secondary);margin-top:0.75rem;">
          Your card details are processed directly by Stripe — we never see them.
        </p>
      </div>
    </div>

  </main>

  <!-- FOOTER (exact copy from index.html) -->
  <footer class="footer" aria-label="Site footer">
    <div class="container">
      <div class="footer-grid grid-4" style="padding-bottom:clamp(2.5rem,6vw,4rem);">

        <div class="footer-brand">
          <a href="index.html" class="nav-logo" aria-label="The Laser Room Stratford — Home">
            The Laser Room<span>Stratford</span>
          </a>
          <p style="margin-top:1rem;">Premium medical-grade laser treatments in the heart of Stratford-upon-Avon. FDA-approved technology. Free consultation for every new client.</p>
          <div class="footer-social" aria-label="Social media links">
            <a href="https://www.facebook.com/The-Laser-Room-104945005289284" class="footer-social-link" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a href="https://www.instagram.com/thelaserroomstratforduponavon" class="footer-social-link" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg>
            </a>
          </div>
        </div>

        <div>
          <h4 class="footer-col-title">Quick Links</h4>
          <nav aria-label="Footer quick links"><ul class="footer-links" role="list">
            <li><a href="index.html" class="footer-link">Home</a></li>
            <li><a href="treatments.html" class="footer-link">Treatments</a></li>
            <li><a href="prices.html" class="footer-link">Prices</a></li>
            <li><a href="about.html" class="footer-link">About Us</a></li>
            <li><a href="faq.html" class="footer-link">FAQ</a></li>
            <li><a href="contact.html" class="footer-link">Contact</a></li>
            <li><a href="privacy.html" class="footer-link">Privacy Policy</a></li>
            <li><a href="terms.html" class="footer-link">Terms &amp; Conditions</a></li>
          </ul></nav>
        </div>

        <div>
          <h4 class="footer-col-title">Treatments</h4>
          <nav aria-label="Footer treatment links"><ul class="footer-links" role="list">
            <li><a href="laser-hair-removal.html" class="footer-link">Laser Hair Removal</a></li>
            <li><a href="laser-tattoo-removal.html" class="footer-link">Laser Tattoo Removal</a></li>
            <li><a href="dermaplane-microneedling.html" class="footer-link">Dermaplane &amp; Microneedling</a></li>
            <li><a href="carbon-laser-facial.html" class="footer-link">Carbon Laser Facial</a></li>
            <li><a href="seven-in-one-facial.html" class="footer-link">7-in-1 Facial</a></li>
          </ul></nav>
        </div>

        <div>
          <h4 class="footer-col-title">Contact Us</h4>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <address style="font-style:normal;"><span>The Mansley Business Centre, Timothys Bridge Road, Stratford Enterprise Park, Stratford-upon-Avon, CV37 9NQ</span></address>
          </div>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.84a16 16 0 0 0 6.08 6.08l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <a href="tel:07301123434">07301 123434</a>
          </div>
          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <a href="mailto:info@thelaserroomstratford.co.uk">info@thelaserroomstratford.co.uk</a>
          </div>
          <div style="margin-top:1.25rem;">
            <h5 style="margin-bottom:0.75rem;color:var(--text-secondary);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;">Hours</h5>
            <div class="footer-hours-row"><span class="footer-hours-day">Monday – Friday</span><span class="footer-hours-time">9AM – 7PM</span></div>
            <div class="footer-hours-row"><span class="footer-hours-day">Sunday</span><span class="footer-hours-time">10AM – 4PM</span></div>
          </div>
        </div>

      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-inner">
          <p class="footer-copyright">&copy; 2026 The Laser Room Stratford. All rights reserved.</p>
          <nav class="footer-legal-links" aria-label="Legal links">
            <a href="privacy.html">Privacy Policy</a>
            <a href="terms.html">Terms &amp; Conditions</a>
          </nav>
        </div>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js" defer></script>
  <script>
  'use strict';
  (function () {

    // ── State ────────────────────────────────────────────────────────────
    const state = {
      duration: null,   // minutes (15|30|45|60)
      date: null,       // 'YYYY-MM-DD'
      time: null,       // 'HH:MM'
      calYear: 0,
      calMonth: 0,
    };

    // ── DOM refs ─────────────────────────────────────────────────────────
    const panels      = [1,2,3,4].map(n => document.getElementById('panel-' + n));
    const stepInds    = [1,2,3,4].map(n => document.getElementById('step-ind-' + n));
    const conns       = ['conn-1-2','conn-2-3','conn-3-4'].map(id => document.getElementById(id));

    // ── Step navigation ──────────────────────────────────────────────────
    function showStep(n) {
      panels.forEach((p, i) => {
        if (!p) return;
        p.classList.toggle('hidden', i !== n - 1);
      });
      stepInds.forEach((s, i) => {
        if (!s) return;
        s.classList.remove('active', 'completed');
        if (i + 1 === n) s.classList.add('active');
        if (i + 1 < n)  s.classList.add('completed');
      });
      conns.forEach((c, i) => {
        if (!c) return;
        c.classList.toggle('completed', i + 1 < n);
      });
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // ── Step 1: Duration ─────────────────────────────────────────────────
    const durationCards = document.querySelectorAll('.duration-card');
    const btnNext1      = document.getElementById('btn-next-1');
    const durationDisp  = document.getElementById('chosen-duration-display');

    durationCards.forEach(card => {
      function select() {
        durationCards.forEach(c => { c.classList.remove('selected'); c.setAttribute('aria-pressed','false'); });
        card.classList.add('selected');
        card.setAttribute('aria-pressed','true');
        state.duration = parseInt(card.dataset.duration, 10);
        btnNext1.disabled = false;
        btnNext1.removeAttribute('aria-disabled');
        if (durationDisp) durationDisp.textContent = state.duration + '-minute';
      }
      card.addEventListener('click', select);
      card.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(); }});
    });

    btnNext1 && btnNext1.addEventListener('click', () => {
      if (!state.duration) return;
      const now = new Date();
      state.calYear  = now.getFullYear();
      state.calMonth = now.getMonth();
      renderCalendar();
      showStep(2);
    });

    // ── Step 2: Calendar ─────────────────────────────────────────────────
    const calGrid      = document.getElementById('cal-grid');
    const calMonthLbl  = document.getElementById('cal-month-label');
    const calPrev      = document.getElementById('cal-prev');
    const calNext      = document.getElementById('cal-next');
    const slotsContainer = document.getElementById('slots-container');
    const slotsGrid    = document.getElementById('slots-grid');
    const noSlotsMsg   = document.getElementById('no-slots-msg');
    const slotsDateLbl = document.getElementById('slots-date-label');
    const btnNext2     = document.getElementById('btn-next-2');
    const btnBack2     = document.getElementById('btn-back-2');

    // Days on which the clinic is open (0=Sun,1=Mon,...,6=Sat)
    // Sat (6) always closed — matches server availability table
    const OPEN_DAYS = [0, 1, 2, 3, 4, 5]; // Sun, Mon–Fri

    const MONTH_NAMES = ['January','February','March','April','May','June',
                         'July','August','September','October','November','December'];

    function renderCalendar() {
      const year  = state.calYear;
      const month = state.calMonth;
      const today = new Date();
      today.setHours(0,0,0,0);
      const maxDate = new Date(today);
      maxDate.setDate(today.getDate() + 90);

      calMonthLbl.textContent = MONTH_NAMES[month] + ' ' + year;

      // First day of month (0=Sun)
      const firstDay = new Date(year, month, 1).getDay();
      // Adjust so week starts Monday (Mon=0 in our grid)
      const startOffset = (firstDay + 6) % 7;
      const daysInMonth = new Date(year, month + 1, 0).getDate();

      calGrid.innerHTML = '';

      // Leading blanks
      for (let i = 0; i < startOffset; i++) {
        const blank = document.createElement('div');
        blank.className = 'cal-day other-month';
        blank.setAttribute('aria-hidden','true');
        calGrid.appendChild(blank);
      }

      for (let d = 1; d <= daysInMonth; d++) {
        const date = new Date(year, month, d);
        date.setHours(0,0,0,0);
        const cell = document.createElement('div');
        cell.className = 'cal-day';
        cell.textContent = d;
        const iso = date.toISOString().slice(0,10);
        cell.dataset.date = iso;

        if (date < today) {
          cell.classList.add('past');
          cell.setAttribute('aria-disabled','true');
        } else if (date > maxDate) {
          cell.classList.add('unavailable');
          cell.setAttribute('aria-disabled','true');
        } else if (!OPEN_DAYS.includes(date.getDay())) {
          cell.classList.add('unavailable');
          cell.setAttribute('aria-label', d + ' — closed');
          cell.setAttribute('aria-disabled','true');
        } else {
          cell.classList.add('available');
          cell.setAttribute('role','gridcell');
          cell.setAttribute('tabindex','0');
          cell.setAttribute('aria-label', d + ' ' + MONTH_NAMES[month]);
          cell.addEventListener('click', () => selectDate(iso, cell));
          cell.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectDate(iso, cell); }
          });
        }

        calGrid.appendChild(cell);
      }

      // Disable prev arrow if current month is this month
      calPrev.disabled = (year === today.getFullYear() && month === today.getMonth());
    }

    function selectDate(iso, cell) {
      document.querySelectorAll('.cal-day.selected').forEach(c => c.classList.remove('selected'));
      cell.classList.add('selected');
      state.date = iso;
      state.time = null;
      btnNext2.disabled = true;
      btnNext2.setAttribute('aria-disabled','true');
      fetchSlots(iso);
    }

    async function fetchSlots(iso) {
      slotsContainer.hidden = false;
      slotsGrid.innerHTML = '<p style="color:var(--text-secondary);">Loading slots…</p>';
      noSlotsMsg.classList.add('hidden');

      const d = new Date(iso);
      const friendly = d.toLocaleDateString('en-GB', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
      slotsDateLbl.textContent = 'Available times for ' + friendly;

      try {
        const res  = await fetch('booking/get-slots.php?date=' + iso + '&duration=' + state.duration);
        const data = await res.json();
        renderSlots(data.slots || []);
      } catch (e) {
        slotsGrid.innerHTML = '';
        noSlotsMsg.textContent = 'Could not load slots. Please refresh and try again.';
        noSlotsMsg.classList.remove('hidden');
      }
    }

    function renderSlots(slots) {
      slotsGrid.innerHTML = '';
      if (!slots.length) {
        noSlotsMsg.classList.remove('hidden');
        return;
      }
      slots.forEach(t => {
        const btn = document.createElement('button');
        btn.className = 'time-slot';
        btn.type = 'button';
        btn.textContent = t;
        btn.setAttribute('aria-label', 'Select ' + t);
        btn.addEventListener('click', () => {
          document.querySelectorAll('.time-slot.selected').forEach(s => s.classList.remove('selected'));
          btn.classList.add('selected');
          state.time = t;
          btnNext2.disabled = false;
          btnNext2.removeAttribute('aria-disabled');
        });
        slotsGrid.appendChild(btn);
      });
    }

    calPrev && calPrev.addEventListener('click', () => {
      if (state.calMonth === 0) { state.calMonth = 11; state.calYear--; }
      else state.calMonth--;
      renderCalendar();
    });

    calNext && calNext.addEventListener('click', () => {
      if (state.calMonth === 11) { state.calMonth = 0; state.calYear++; }
      else state.calMonth++;
      renderCalendar();
    });

    btnNext2 && btnNext2.addEventListener('click', () => {
      if (!state.date || !state.time) return;
      updateSummary();
      showStep(3);
    });

    btnBack2 && btnBack2.addEventListener('click', () => showStep(1));

    // ── Step 3: Summary + Form ───────────────────────────────────────────
    const btnBack3 = document.getElementById('btn-back-3');
    btnBack3 && btnBack3.addEventListener('click', () => showStep(2));

    function updateSummary() {
      document.getElementById('sum-duration').textContent = state.duration + ' minutes';
      const d = new Date(state.date + 'T12:00:00');
      document.getElementById('sum-date').textContent = d.toLocaleDateString('en-GB', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
      document.getElementById('sum-time').textContent = state.time;
    }

    // ── Form submission ───────────────────────────────────────────────────
    const bookingForm = document.getElementById('booking-form');
    const errorBox    = document.getElementById('booking-error');
    const btnSubmit   = document.getElementById('btn-submit');

    bookingForm && bookingForm.addEventListener('submit', async e => {
      e.preventDefault();
      errorBox.classList.add('hidden');
      errorBox.textContent = '';

      const name  = document.getElementById('b-name').value.trim();
      const email = document.getElementById('b-email').value.trim();
      const phone = document.getElementById('b-phone').value.trim();
      const notes = document.getElementById('b-notes').value.trim();

      if (!name || name.length < 2)        return showError('Please enter your full name.');
      if (!email || !email.includes('@'))  return showError('Please enter a valid email address.');
      if (!phone || phone.length < 7)      return showError('Please enter a valid phone number.');

      btnSubmit.disabled = true;
      btnSubmit.textContent = 'Processing…';
      showStep(4);

      try {
        const body = new URLSearchParams({
          name, email, phone, notes,
          duration: state.duration,
          date: state.date,
          time: state.time,
          website: '', // honeypot
        });
        const res  = await fetch('booking/submit.php', { method: 'POST', body });
        const data = await res.json();

        if (data.success && data.checkout_url) {
          window.location.href = data.checkout_url;
        } else {
          showStep(3);
          showError(data.error || 'Something went wrong. Please try again or call 07301 123434.');
          btnSubmit.disabled = false;
          btnSubmit.textContent = 'Pay £25.00 Deposit';
        }
      } catch (err) {
        showStep(3);
        showError('Network error. Please check your connection and try again, or call 07301 123434.');
        btnSubmit.disabled = false;
        btnSubmit.textContent = 'Pay £25.00 Deposit';
      }
    });

    function showError(msg) {
      errorBox.textContent = msg;
      errorBox.classList.remove('hidden');
      errorBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

  })();
  </script>

</body>
</html>
