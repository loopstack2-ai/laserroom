<?php // No logic needed ?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Cancelled — The Laser Room Stratford</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .cancel-panel {
      max-width: 560px;
      margin: 4rem auto;
      padding: clamp(2rem, 5vw, 3rem);
      background: var(--surface, #1a1a2e);
      border-radius: 1rem;
      border: 1px solid rgba(255,255,255,0.08);
      text-align: center;
    }
    .cancel-panel .icon-wrap {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(240,80,80,0.12);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
    }
    .cancel-panel .icon-wrap svg {
      width: 32px;
      height: 32px;
      stroke: #f05050;
    }
    .cancel-panel h1 {
      margin-bottom: 0.75rem;
      font-size: clamp(1.5rem, 4vw, 2rem);
    }
    .cancel-panel p {
      color: var(--text-secondary, #aaa);
      margin-bottom: 2rem;
      line-height: 1.7;
    }
    .cta-group {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      justify-content: center;
    }
  </style>
</head>
<body>

  <!-- NAV START -->
  <nav class="nav" aria-label="Main navigation">
    <div class="nav-inner">

      <div class="nav-logo-container rainbow-glow">
        <a href="../index.html" class="nav-logo" aria-label="The Laser Room Stratford — Home">
          The Laser Room<span>Stratford</span>
        </a>
      </div>

      <ul class="nav-links" role="list">
        <li><a href="../index.html" class="nav-link">Home</a></li>
        <li><a href="../treatments.html" class="nav-link">Treatments</a></li>
        <li><a href="../prices.html" class="nav-link">Prices</a></li>
        <li><a href="../about.html" class="nav-link">About</a></li>
        <li><a href="../faq.html" class="nav-link">FAQ</a></li>
        <li><a href="../contact.html" class="nav-link">Contact</a></li>
      </ul>

      <div class="nav-cta">
        <a href="tel:07301123434" class="btn-primary btn-sm rainbow-glow magnetic" aria-label="Call to book a free consultation">
          Book Free Consultation
        </a>
      </div>

      <button
        class="nav-hamburger"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="mobile-nav"
      >
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>

    <div class="nav-mobile" id="mobile-nav" role="dialog" aria-label="Mobile navigation">
      <ul role="list">
        <li><a href="../index.html" class="nav-link">Home</a></li>
        <li><a href="../treatments.html" class="nav-link">Treatments</a></li>
        <li><a href="../prices.html" class="nav-link">Prices</a></li>
        <li><a href="../about.html" class="nav-link">About</a></li>
        <li><a href="../faq.html" class="nav-link">FAQ</a></li>
        <li><a href="../contact.html" class="nav-link">Contact</a></li>
      </ul>
      <a href="tel:07301123434" class="btn-primary rainbow-glow magnetic mt-4">Book Free Consultation</a>
      <p class="mt-2" style="font-size:0.9rem;color:var(--text-secondary);text-align:center;">
        <a href="tel:07301123434" style="color:var(--brand-violet);">07301 123434</a>
      </p>
    </div>
  </nav>
  <!-- NAV END -->

  <main id="main-content">
    <div class="container" style="padding-top:2rem;padding-bottom:5rem;">

      <div class="cancel-panel">

        <div class="icon-wrap">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
               stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <line x1="15" y1="9" x2="9" y2="15"/>
            <line x1="9" y1="9" x2="15" y2="15"/>
          </svg>
        </div>

        <h1>Payment Cancelled</h1>
        <p>
          No worries — your slot has not been reserved and no charge has been made to your card.
          You can try again whenever you're ready, or give us a call and we'll book you in directly.
        </p>

        <div class="cta-group">
          <a href="../booking.php" class="btn-primary magnetic rainbow-glow">
            Try Again &rarr;
          </a>
          <a href="tel:07301123434" class="btn-secondary magnetic">
            Call Us Instead
          </a>
        </div>

      </div>

    </div>
  </main>

  <!-- FOOTER START -->
  <footer class="footer" aria-label="Site footer">
    <div class="container">

      <div class="footer-grid grid-4" style="padding-bottom:clamp(2.5rem,6vw,4rem);">

        <div class="footer-brand">
          <a href="../index.html" class="nav-logo" aria-label="The Laser Room Stratford — Home">
            The Laser Room<span>Stratford</span>
          </a>
          <p style="margin-top:1rem;">Premium medical-grade laser treatments in the heart of Stratford-upon-Avon. FDA-approved technology. Free consultation for every new client.</p>

          <div class="footer-social" aria-label="Social media links">
            <a href="https://www.facebook.com/The-Laser-Room-104945005289284" class="footer-social-link" aria-label="The Laser Room Stratford on Facebook" target="_blank" rel="noopener noreferrer">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
            <a href="https://www.instagram.com/thelaserroomstratforduponavon" class="footer-social-link" aria-label="The Laser Room Stratford on Instagram" target="_blank" rel="noopener noreferrer">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <circle cx="12" cy="12" r="4"/>
                <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/>
              </svg>
            </a>
          </div>
        </div>

        <div>
          <h4 class="footer-col-title">Quick Links</h4>
          <nav aria-label="Footer quick links">
            <ul class="footer-links" role="list">
              <li><a href="../index.html" class="footer-link">Home</a></li>
              <li><a href="../treatments.html" class="footer-link">Treatments</a></li>
              <li><a href="../prices.html" class="footer-link">Prices</a></li>
              <li><a href="../about.html" class="footer-link">About Us</a></li>
              <li><a href="../faq.html" class="footer-link">FAQ</a></li>
              <li><a href="../contact.html" class="footer-link">Contact &amp; Booking</a></li>
              <li><a href="../privacy.html" class="footer-link">Privacy Policy</a></li>
              <li><a href="../terms.html" class="footer-link">Terms &amp; Conditions</a></li>
            </ul>
          </nav>
        </div>

        <div>
          <h4 class="footer-col-title">Treatments</h4>
          <nav aria-label="Footer treatment links">
            <ul class="footer-links" role="list">
              <li><a href="../laser-hair-removal.html" class="footer-link">Laser Hair Removal</a></li>
              <li><a href="../laser-tattoo-removal.html" class="footer-link">Laser Tattoo Removal</a></li>
              <li><a href="../dermaplane-microneedling.html" class="footer-link">Dermaplane &amp; Microneedling</a></li>
              <li><a href="../carbon-laser-facial.html" class="footer-link">Carbon Laser Facial</a></li>
              <li><a href="../seven-in-one-facial.html" class="footer-link">7-in-1 Facial</a></li>
            </ul>
          </nav>
        </div>

        <div>
          <h4 class="footer-col-title">Contact Us</h4>

          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <address style="font-style:normal;">
              <span>The Mansley Business Centre, Timothys Bridge Road, Stratford Enterprise Park, Stratford-upon-Avon, CV37 9NQ</span>
            </address>
          </div>

          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.84a16 16 0 0 0 6.08 6.08l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
            <a href="tel:07301123434">07301 123434</a>
          </div>

          <div class="footer-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            <a href="mailto:info@thelaserroomstratford.co.uk">info@thelaserroomstratford.co.uk</a>
          </div>

          <div style="margin-top:1.25rem;">
            <h5 style="margin-bottom:0.75rem;color:var(--text-secondary);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;">Hours</h5>
            <div class="footer-hours-row">
              <span class="footer-hours-day">Monday – Friday</span>
              <span class="footer-hours-time">9AM – 6PM</span>
            </div>
            <div class="footer-hours-row">
              <span class="footer-hours-day">Saturday – Sunday</span>
              <span class="footer-hours-time">11AM – 4PM</span>
            </div>
          </div>

          <p style="margin-top:1rem;font-size:0.85rem;color:var(--text-secondary);">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="var(--brand-teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;width:14px;height:14px;vertical-align:middle;margin-right:0.3rem;" aria-hidden="true">
              <rect x="1" y="3" width="15" height="13" rx="2"/>
              <path d="M16 8h4l3 3v5h-7V8z"/>
              <circle cx="5.5" cy="18.5" r="2.5"/>
              <circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
            Free parking outside during appointments
          </p>
        </div>

      </div>

    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-inner">
          <p class="footer-copyright">&copy; 2026 The Laser Room Stratford. All rights reserved.</p>
          <nav class="footer-legal-links" aria-label="Legal links">
            <a href="../privacy.html">Privacy Policy</a>
            <a href="../terms.html">Terms &amp; Conditions</a>
          </nav>
        </div>
      </div>
    </div>
  </footer>
  <!-- FOOTER END -->

  <script src="../assets/js/main.js" defer></script>

</body>
</html>
