# Project Plan — The Laser Room Stratford Website Rebuild
**Prepared by: Atlas (Planner Agent)**
**Date: 2026-04-01**
**Status: Awaiting Morgan's approval before any code is written**

---

## 1. TECH STACK DECISION

### Recommendation: Pure HTML + CSS + JS + PHP

**Decision: Pure HTML/CSS/JS + PHP. Do not use Astro.**

**Rationale:**

Fasthosts Linux hosting runs Apache + PHP with no Node.js runtime. Deployment is via FTP only. This eliminates any build-tool approach from the server side entirely.

Astro is a compelling framework for static sites, but it requires a local Node.js build step (`npm run build`) before every deployment. While this is technically feasible locally, it introduces:
- A mandatory local toolchain dependency (Node.js, npm, Astro CLI)
- An extra build step before every content update
- Risk of build failures blocking deployment
- Unnecessary complexity for a project that will likely be maintained by non-developers
- No benefit at runtime, since Astro's output is also static HTML

The design specification — all 8 signature visual effects, glassmorphism, aurora backgrounds, rainbow glow, laser beams, scroll reveals, magnetic buttons — is entirely achievable in pure CSS and vanilla JavaScript. None of these effects require a framework. The CSS `@property` custom property registration, `backdrop-filter`, `conic-gradient`, and Intersection Observer API are all native browser features.

**Verdict:** Pure HTML + CSS + JS + PHP delivers the full design spec with zero build toolchain, maximum Fasthosts compatibility, and the simplest possible update workflow (edit file → FTP upload → done).

---

## 2. COMPLETE SITEMAP

| File | Page Title | Description |
|------|------------|-------------|
| `index.html` | Home | Hero, trust bar, treatment overview, why choose us, hours, testimonials, CTA, footer |
| `treatments.html` | All Treatments | Full grid/list of all 5 treatments with descriptions and links |
| `laser-hair-removal.html` | Laser Hair Removal | Full treatment page, SEO-optimised |
| `laser-tattoo-removal.html` | Laser Tattoo Removal | Full treatment page, SEO-optimised |
| `dermaplane-microneedling.html` | Dermaplane & Microneedling | Full treatment page, SEO-optimised |
| `carbon-laser-facial.html` | Carbon Laser Facial | Full treatment page, SEO-optimised |
| `seven-in-one-facial.html` | 7-in-1 Facial | Full treatment page, SEO-optimised |
| `prices.html` | Pricing & Free Consultation | Free consultation CTA, contact-for-prices approach |
| `about.html` | About The Clinic | Clinic story, qualifications, technology, referral offer |
| `faq.html` | FAQ | Frequently asked questions |
| `contact.html` | Book Now / Contact | Booking form, map embed, contact details |
| `privacy.html` | Privacy Policy | GDPR-compliant privacy policy |
| `terms.html` | Terms & Conditions | Standard terms |

**Total: 13 pages**

---

## 3. COMPONENT INVENTORY

All components are built as reusable HTML patterns included in every page. Since this is pure HTML (no templating engine), each component will be maintained as a well-commented block that Ravi/Isla copy consistently across pages. A shared `components.md` reference will document the canonical markup for each.

### Global Components (appear on every page)

| Component | Description | File(s) |
|-----------|-------------|---------|
| `<head>` block | Meta tags, canonical, Open Graph, font imports, CSS link | All HTML files |
| Navigation | Sticky nav, transparent-to-frosted on scroll, hamburger mobile, rainbow-glow logo container | All HTML files |
| Footer | Full contact details, social links, opening hours, copyright, nav links | All HTML files |

### Section-Level Components

| Component | Description | Used On |
|-----------|-------------|---------|
| `hero` | Laser beam background, headline with rainbow container, dual CTA (primary + secondary), fade-in text | index.html, optionally treatment pages |
| `trust-bar` | Glowing badge strip: FDA Approved, CE Certified, Free Consultation, All Skin Types, Men & Women, Free Parking | index.html, treatments.html, treatment pages |
| `aurora-section` | Wrapper with drifting aurora gradient pseudo-element background | index.html (Why Choose Us, Final CTA), about.html, prices.html |
| `cta-section` | Full-width aurora section with rainbow-glow primary CTA button | All pages (footer CTA before footer) |
| `section-divider` | Thin horizontal rainbow laser-glow line dividing sections | All pages |
| `page-hero` | Inner-page hero — smaller than homepage hero, with page title and breadcrumb | All pages except index.html |

### Card Components

| Component | Description | Used On |
|-----------|-------------|---------|
| `treatment-card` | Glassmorphism card — backdrop-filter blur, rainbow-glow on hover, SVG icon with laser-trace on hover, title, short description, CTA link | index.html, treatments.html |
| `treatment-card--large` | Expanded version with full description, benefits list, rainbow-glow | treatments.html, individual treatment pages |
| `trust-badge` | Individual pill badge with pulsing icon | trust-bar component |
| `why-card` | Feature card within "Why Choose Us" section — icon, heading, description | index.html, about.html |
| `testimonial-card` | Quote card placeholder — name, quote text, glassmorphism style | index.html, about.html |
| `faq-item` | Accordion item — question toggle, answer expand/collapse | faq.html |
| `stat-block` | Large number + label — e.g. "5 Treatments", "Hundreds of Clients" | index.html, about.html |

### Form Components

| Component | Description | Used On |
|-----------|-------------|---------|
| `booking-form` | Full contact form: name, phone, email, treatment interest, message, preferred contact time, honeypot, submit | contact.html |
| `form-field` | Individual labelled input/textarea/select with validation state styles | contact.html |
| `form-success` | Success message shown after AJAX submission | contact.html |
| `form-error` | Error message shown on failed submission | contact.html |

### UI Utility Components

| Component | Description |
|-----------|-------------|
| `btn-primary` | Rainbow-glow, magnetic CTA button ("Book Free Consultation") |
| `btn-secondary` | Ghost/outline button ("Explore Treatments") |
| `rainbow-divider` | Thin animated conic-gradient line |
| `scroll-reveal` | `.reveal` class applied to any element for scroll-triggered fade-in |
| `laser-beam` | Absolutely positioned beam divs injected into hero via JS |

---

## 4. DESIGN SYSTEM CONFIRMATION

The following design tokens are confirmed from the brief and must be implemented exactly as written in `assets/css/style.css`.

### Colour Palette — CSS Custom Properties

```css
:root {
  /* Backgrounds */
  --bg-primary:    #0a0a0f;
  --bg-secondary:  #0f0f1a;
  --bg-card:       rgba(255, 255, 255, 0.04);

  /* Text */
  --text-primary:  #f8f8ff;
  --text-secondary:#a8a8c0;
  --text-accent:   #c084fc;

  /* Brand */
  --brand-violet:  #c084fc;
  --brand-pink:    #f472b6;
  --brand-teal:    #38bdf8;
  --brand-gold:    #fbbf24;

  /* Rainbow gradient */
  --rainbow: linear-gradient(
    135deg,
    #f472b6, #c084fc, #818cf8,
    #38bdf8, #34d399, #fbbf24, #f472b6
  );

  /* Functional */
  --border:        rgba(255, 255, 255, 0.08);
  --border-hover:  rgba(192, 132, 252, 0.4);
  --shadow-glow:   0 0 40px rgba(192, 132, 252, 0.2);
}
```

### Typography

- **Display font:** Playfair Display (weights: 400, 600, 700) — all headings
- **Body font:** DM Sans (weights: 300, 400, 500) — all body text, UI elements
- Both loaded from Google Fonts with `display=swap` for performance

```css
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap');

:root {
  --font-display: 'Playfair Display', Georgia, serif;
  --font-body:    'DM Sans', system-ui, sans-serif;
}

h1 { font-family: var(--font-display); font-size: clamp(2.5rem, 6vw, 5rem); font-weight: 700; }
h2 { font-family: var(--font-display); font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 600; }
h3 { font-family: var(--font-body);    font-size: clamp(1.1rem, 2vw, 1.4rem); font-weight: 500; }
```

### Spacing & Layout

```css
:root {
  --section-padding: clamp(4rem, 10vw, 8rem) 0;
  --container-width: min(1200px, 90vw);
  --card-radius: 24px;
  --button-radius: 100px;
}
```

### All 8 Signature Visual Effects — Confirmed

| # | Effect | Implementation |
|---|--------|----------------|
| 1 | Rainbow Laser Glow | `@property --angle`, `conic-gradient` rotating border, `rotate-rainbow` keyframe animation |
| 2 | Laser Beam Hero Background | Absolutely positioned `.laser-beam` divs, `beam-sweep` keyframe, multiple beams with staggered delays |
| 3 | Glassmorphism Cards | `backdrop-filter: blur(20px)`, `rgba` backgrounds, `border: 1px solid rgba(255,255,255,0.1)` |
| 4 | Scroll Reveal Animations | IntersectionObserver, `.reveal` / `.reveal.visible` classes, staggered `data-delay` attributes |
| 5 | Aurora Background Sections | `::before` pseudo-element with multiple radial gradients, `aurora-drift` keyframe animation |
| 6 | Glowing Trust Badges | `icon-pulse` keyframe, `drop-shadow` filter animation on badge icons |
| 7 | Magnetic CTA Buttons | `mousemove` event, `getBoundingClientRect`, subtle `translate` offset on hover |
| 8 | Treatment Icon Laser Trace | SVG `stroke-dasharray`/`stroke-dashoffset` transition on `.treatment-card:hover` |

---

## 5. SEO PLAN

### Keyword Strategy

**Primary Keyword:**
- `laser hair removal Stratford-upon-Avon`

**Secondary Keywords:**
- `laser tattoo removal Stratford`
- `carbon laser facial Warwickshire`
- `aesthetics clinic Stratford-upon-Avon`
- `laser hair removal Warwickshire`
- `microneedling Stratford-upon-Avon`
- `laser treatments Stratford`
- `beauty clinic Stratford-upon-Avon`
- `laser hair removal all skin types`
- `medical grade laser hair removal`
- `dermaplane facial Stratford`

### Page Titles and Meta Descriptions

Each title must be under 60 characters. Each description must be under 160 characters.

---

**index.html — Home**
- Title: `The Laser Room Stratford | Laser Treatments Stratford-upon-Avon`
- Description: `Award-winning laser hair removal, tattoo removal & skin treatments in Stratford-upon-Avon. FDA-approved technology. Free consultation & patch test. Book today.`

---

**treatments.html — All Treatments**
- Title: `Laser Treatments Stratford-upon-Avon | The Laser Room`
- Description: `Explore our full range of medical-grade laser treatments in Stratford-upon-Avon — hair removal, tattoo removal, facials & more. All skin types welcome.`

---

**laser-hair-removal.html**
- Title: `Laser Hair Removal Stratford-upon-Avon | The Laser Room`
- Description: `Medical-grade laser hair removal in Stratford-upon-Avon. FDA-approved, safe for all skin tones. Free consultation & patch test. Men & women welcome.`

---

**laser-tattoo-removal.html**
- Title: `Laser Tattoo Removal Stratford | The Laser Room Stratford`
- Description: `Pico laser tattoo removal in Stratford-upon-Avon. Faster results, fewer sessions. Effective on all ink colours. Free consultation included.`

---

**dermaplane-microneedling.html**
- Title: `Dermaplane & Microneedling Stratford-upon-Avon | TLR`
- Description: `Professional dermaplane and microneedling in Stratford-upon-Avon. Reduce wrinkles, acne scars & hyperpigmentation. Free skin analysis with packages.`

---

**carbon-laser-facial.html**
- Title: `Carbon Laser Facial Stratford | Hollywood Peel | TLR`
- Description: `Carbon laser facial (Hollywood Peel) in Stratford-upon-Avon. Instant glow, reduced pores, even skin tone. Minimal downtime. Book your free consultation.`

---

**seven-in-one-facial.html**
- Title: `7-in-1 Facial Stratford-upon-Avon | The Laser Room`
- Description: `7-in-1 advanced facial in Stratford-upon-Avon. Seven technologies targeting fine lines, pores, hydration & uneven tone. Book a free consultation today.`

---

**prices.html — Pricing**
- Title: `Treatment Prices | The Laser Room Stratford-upon-Avon`
- Description: `Competitive laser treatment prices in Stratford-upon-Avon. Free initial consultation for all new clients. Contact us for a personalised quote.`

---

**about.html — About**
- Title: `About The Laser Room | Stratford-upon-Avon Aesthetics`
- Description: `Fully qualified, insured & accredited clinicians using FDA-approved medical-grade laser technology. Safe for all skin types. Stratford-upon-Avon's premier laser clinic.`

---

**faq.html — FAQ**
- Title: `FAQ | Laser Treatments Stratford | The Laser Room`
- Description: `Answers to your questions about laser hair removal, tattoo removal and skin treatments at The Laser Room Stratford. Free patch test for all new clients.`

---

**contact.html — Contact / Book**
- Title: `Book a Consultation | The Laser Room Stratford-upon-Avon`
- Description: `Book your free consultation at The Laser Room Stratford. Call 07301 123434 or use our online form. Located at Stratford Enterprise Park, CV37 9NQ.`

---

**privacy.html — Privacy Policy**
- Title: `Privacy Policy | The Laser Room Stratford`
- Description: `Privacy policy for The Laser Room Stratford. We are fully GDPR-compliant and your information is never shared with third parties.`

---

**terms.html — Terms & Conditions**
- Title: `Terms & Conditions | The Laser Room Stratford`
- Description: `Terms and conditions for treatments and bookings at The Laser Room Stratford, Stratford-upon-Avon, Warwickshire.`

---

### Local Business Schema Markup

A `LocalBusiness` (sub-type: `MedicalBusiness` / `HealthAndBeautyBusiness`) JSON-LD block must be placed in the `<head>` of `index.html` (and optionally repeated on contact.html).

**Schema outline:**

```json
{
  "@context": "https://schema.org",
  "@type": "HealthAndBeautyBusiness",
  "name": "The Laser Room Stratford",
  "url": "https://www.thelaserroomstratford.co.uk",
  "telephone": "07301123434",
  "email": "info@thelaserroomstratford.co.uk",
  "image": "https://www.thelaserroomstratford.co.uk/assets/images/og-image.jpg",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "The Mansley Business Centre, Timothys Bridge Road, Stratford Enterprise Park",
    "addressLocality": "Stratford-upon-Avon",
    "addressRegion": "Warwickshire",
    "postalCode": "CV37 9NQ",
    "addressCountry": "GB"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 52.1856,
    "longitude": -1.7078
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
      "opens": "09:00",
      "closes": "18:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Saturday","Sunday"],
      "opens": "11:00",
      "closes": "16:00"
    }
  ],
  "priceRange": "££",
  "currenciesAccepted": "GBP",
  "paymentAccepted": "Cash, Credit Card",
  "hasMap": "https://maps.google.com/?q=The+Mansley+Business+Centre+Stratford-upon-Avon+CV37+9NQ",
  "sameAs": [
    "https://www.facebook.com/The-Laser-Room-104945005289284",
    "https://www.instagram.com/thelaserroomstratforduponavon"
  ],
  "description": "Premium medical-grade laser treatments in Stratford-upon-Avon. FDA-approved & CE Certified technology. Laser hair removal, tattoo removal and skin treatments for all skin types.",
  "founder": {},
  "knowsAbout": [
    "Laser Hair Removal",
    "Laser Tattoo Removal",
    "Carbon Laser Facial",
    "Microneedling",
    "Dermaplane"
  ]
}
```

Note: Geo coordinates above are approximate for Stratford Enterprise Park. Ravi should verify exact coordinates using the postcode CV37 9NQ before final deployment.

### Additional SEO Considerations

- All pages must include `<link rel="canonical" href="https://www.thelaserroomstratford.co.uk/[page].html" />`
- Open Graph tags required on all pages (og:title, og:description, og:image, og:url, og:type)
- Twitter Card meta tags required
- `sitemap.xml` must list all 13 pages with `<lastmod>` and `<priority>`
- "Stratford-upon-Avon" or "Stratford" must appear in H1 or title of every treatment page
- Alt text on all images must include location and treatment keywords where natural

---

## 6. FOLDER STRUCTURE

Exact layout — no files created outside this structure without Morgan's approval.

```
/ (web root — uploaded to Fasthosts via FTP)
│
├── index.html
├── treatments.html
├── laser-hair-removal.html
├── laser-tattoo-removal.html
├── dermaplane-microneedling.html
├── carbon-laser-facial.html
├── seven-in-one-facial.html
├── prices.html
├── about.html
├── faq.html
├── contact.html
├── privacy.html
├── terms.html
│
├── contact.php
├── .htaccess
├── robots.txt
├── sitemap.xml
│
└── assets/
    ├── css/
    │   └── style.css          ← single CSS file, all styles
    ├── js/
    │   └── main.js            ← single JS file, all scripts
    └── images/
        ├── logo.svg           ← clinic logo (or logo.png)
        ├── og-image.jpg       ← Open Graph image (1200×630px)
        ├── hero-bg.jpg        ← optional static hero background
        ├── placeholder-team.jpg     ← team/clinic photo placeholder
        └── [treatment images]       ← one per treatment, named consistently
                                        e.g. laser-hair-removal.jpg
                                            laser-tattoo-removal.jpg
                                            carbon-laser-facial.jpg
                                            dermaplane-microneedling.jpg
                                            seven-in-one-facial.jpg
```

**Notes:**
- No subdirectories for individual treatment pages — all HTML files sit at root level for clean URLs and simple `.htaccess` rewrites if needed later
- All images must be optimised to under 300KB before FTP upload (CONTENT_GUIDE.md will cover this)
- No `node_modules`, `package.json`, `.git` or build artifacts uploaded to Fasthosts — only the files listed above
- `assets/` is the only subdirectory

---

## 7. BUILD ORDER

This is the exact sequence in which Ravi and Isla will build deliverables. Each stage must be approved by Morgan before the next begins.

### Stage 1 — Atlas Planning (current)
- [x] Read CLAUDE.md in full
- [x] Write `project_plan.md`
- [x] Create/update `WEBSITE_STATE.json`
- [ ] **Awaiting Morgan approval**

---

### Stage 2 — Ravi: Backend
Deliverables:
1. `contact.php` — form handler with honeypot, validation, sanitisation, email send, auto-reply, JSON response
2. `.htaccess` — HTTPS redirect, security headers, gzip, cache headers, directory browsing block, 404 redirect, vulnerability scanner blocks
3. `robots.txt` — allow all, sitemap reference
4. `sitemap.xml` — all 13 pages with correct domain, lastmod, priority

**Ravi reports to Morgan. Theo QAs all four files. Morgan approves before Stage 3.**

---

### Stage 3 — Isla: CSS + JS Foundation
Deliverables:
1. `assets/css/style.css`
   - CSS reset
   - Custom properties (all design tokens from Section 4)
   - `@property --angle` declaration
   - All keyframe animations: `rotate-rainbow`, `beam-sweep`, `aurora-drift`, `icon-pulse`, `scroll-reveal`
   - Typography styles
   - Layout utilities (container, section, grid)
   - Navigation styles (all states: default, scrolled, mobile open)
   - Footer styles
   - Button styles (`btn-primary` with rainbow-glow, `btn-secondary`)
   - Trust badge styles
   - Treatment card styles (glassmorphism + rainbow-glow + laser-trace)
   - Aurora section styles
   - Hero styles
   - Page-hero styles
   - Form styles
   - FAQ accordion styles
   - Scroll reveal base styles
   - Responsive breakpoints (mobile-first: 375px base, 768px tablet, 1024px desktop, 1200px wide)

2. `assets/js/main.js`
   - Navigation scroll behaviour (transparent → frosted)
   - Hamburger menu toggle
   - Smooth scroll for anchor links
   - Laser beam DOM injection and animation
   - Scroll reveal Intersection Observer
   - Staggered delay calculation for grid items
   - Magnetic button effect
   - FAQ accordion
   - Contact form AJAX submission + success/error handling
   - Form field validation

**Isla reports to Morgan. Theo QAs style.css and main.js for completeness of all 8 effects. Morgan approves before Stage 4.**

---

### Stage 4 — Isla: Home Page (index.html)
Sections in order:
1. `<head>` — meta, canonical, OG tags, LocalBusiness schema, font import, CSS link
2. Navigation
3. Hero — laser beams, rainbow headline container, "Reveal Your Smoothest Skin" H1, subheading, dual CTAs
4. Trust bar — 6 glowing badges
5. Treatments overview — 6 glassmorphism cards (one per treatment) with rainbow hover glow
6. "Where Science Meets Beauty" — Why Choose Us, aurora section, why-cards
7. Opening hours + location/address block
8. Testimonials — placeholder cards (space for real content)
9. Referral offer — "Love your results? Share the love..."
10. Final CTA — aurora section, rainbow-glow "Book Free Consultation" button
11. Footer

**Isla reports. Theo full QA (all 8 effects, content accuracy, mobile, HTML quality). Morgan approves before Stage 5.**

---

### Stage 5 — Isla: Treatments Hub (treatments.html)
- Page hero
- Trust bar
- All 5 treatment cards (large version) with full descriptions from brief
- Each card links to its individual treatment page
- Final CTA section
- Full nav + footer

**Isla reports. Theo QAs. Morgan approves.**

---

### Stage 6 — Isla: Individual Treatment Pages (5 pages)
Build in this order:

1. `laser-hair-removal.html` — highest SEO priority
2. `laser-tattoo-removal.html`
3. `carbon-laser-facial.html`
4. `dermaplane-microneedling.html`
5. `seven-in-one-facial.html`

Each page structure:
- Page hero with treatment name and "Stratford-upon-Avon" in H1
- Treatment description (full content from brief)
- Benefits list
- Trust bar
- "How it works" section
- FAQ section (treatment-specific questions)
- CTA section
- Nav + Footer

**Isla reports after EACH page. Theo QAs EACH page. Morgan approves each before moving to next.**

---

### Stage 7 — Isla: Supporting Pages
Build in this order:

1. `prices.html` — Free consultation prominently featured, "contact for personalised pricing" approach, treatment list without prices, CTA heavy
2. `about.html` — Clinic story, qualifications, FDA/CE technology details, two laser machines (diode + triple wavelength), referral offer 10%, team placeholder
3. `faq.html` — Accordion FAQ covering: what to expect, pain levels, number of sessions, skin types, patch test, aftercare, pricing questions
4. `contact.html` — Booking form connected to contact.php, opening hours, address, phone, email, Google Maps embed (iframe), parking info

**Isla reports after each. Theo QAs each. Morgan approves each.**

---

### Stage 8 — Isla: Legal Pages
1. `privacy.html` — GDPR-compliant, mentions data collected (form submissions only), no third-party sharing, contact details for data requests
2. `terms.html` — Booking terms, cancellation policy placeholder, treatment disclaimer

**Isla reports after each. Theo QAs each. Morgan approves.**

---

### Stage 9 — Isla: Polish Pass
- Cross-browser review (Chrome, Firefox, Safari, Edge)
- Mobile viewport testing at 375px, 390px, 414px, 768px
- Animation performance review — ensure no jank on scroll
- Final check all 8 effects active and correct
- Check all phone numbers, emails, addresses consistent across all 13 pages
- Verify all internal links work
- Optimise image placeholders to < 300KB

**Isla reports. Theo final QA pass. Morgan approves.**

---

### Stage 10 — Morgan: Deployment Guide
- Write `DEPLOYMENT_GUIDE.md` — step-by-step Fasthosts FTP upload instructions
- Write `CONTENT_GUIDE.md` — how to replace placeholder images, update prices
- Present complete site to client

---

## 8. RISK NOTES

### High Priority Risks

**R1 — `@property` CSS (Rainbow Glow Effect)**
The rotating rainbow border relies on `@property --angle` for CSS custom property animation. This is supported in Chrome 85+, Edge 85+, Safari 16.4+, Firefox 128+. It is NOT supported in older Safari (pre-16.4) or Firefox (pre-128).

Mitigation: Implement a CSS fallback so the button still looks premium if `@property` is unsupported — use a static conic gradient or a simple violet border. Use `@supports` to apply the animated version conditionally. Do NOT let the button look broken in older Safari.

```css
/* Fallback */
.rainbow-glow {
  border: 2px solid var(--brand-violet);
}
/* Enhanced */
@supports (background: conic-gradient(red, blue)) {
  .rainbow-glow {
    /* full rainbow glow implementation */
  }
}
```

---

**R2 — `backdrop-filter` (Glassmorphism Cards)**
`backdrop-filter: blur()` requires the element to have a translucent background to show the blur. On fully opaque backgrounds it has no visible effect. All glassmorphism cards must have something behind them to blur.

Additionally, `backdrop-filter` is not hardware-accelerated on all devices and can cause performance issues with many blurred elements on screen simultaneously.

Mitigation: Use `will-change: backdrop-filter` sparingly. Limit the number of blurred elements visible at once. Ensure the dark background behind cards is visually complex enough for the blur to be meaningful. Provide a non-blurred fallback: `@supports not (backdrop-filter: blur(1px)) { .treatment-card { background: rgba(15, 15, 26, 0.9); } }`.

---

**R3 — Contact Form Email Delivery (PHP `mail()`)**
Fasthosts PHP `mail()` can land in spam if SPF/DKIM records are not configured for the domain. The auto-reply to the client is especially vulnerable.

Mitigation: Ravi must use properly formatted headers including `From:` set to a valid address at the domain (not just `info@...` as From when sending from server). Recommend adding `Reply-To` header. Document in DEPLOYMENT_GUIDE.md that the client should ask Fasthosts to confirm mail() is enabled and SPF records are set. Consider noting that if delivery is unreliable, PHPMailer with SMTP would be the upgrade path (but requires no Composer, just PHPMailer as a single included file).

---

**R4 — Magnetic Button on Touch Devices**
The magnetic button effect uses `mousemove` which does not fire on touch/mobile. It must only activate on pointer devices.

Mitigation: In `main.js`, check for `window.matchMedia('(hover: hover)')` before attaching the magnetic effect. Or use pointer events with `pointerType === 'mouse'` check. Ensure `mouseleave` always resets transform to prevent stuck positions.

---

**R5 — No Images Currently Available**
The brief specifies placeholder images. The site will be built with tasteful placeholder treatments using CSS gradients and SVG illustrations. Real photos must be provided by the client before launch.

Mitigation: Every image `<img>` tag must include a descriptive `alt` attribute regardless. Isla must create attractive placeholder states using CSS gradient backgrounds (using the brand palette) rather than broken image icons or grey boxes. `CONTENT_GUIDE.md` must clearly document every image filename, recommended dimensions, and instructions for replacement.

---

**R6 — Google Fonts — External Dependency**
Google Fonts are loaded via `@import`. If the client's visitors are in a network that blocks Google's CDN (rare), fonts will fall back to Georgia (Playfair) and system-ui (DM Sans). This is acceptable — both fallbacks are legible.

However, Google Fonts load adds a render-blocking request. Mitigation: Use `<link rel="preconnect" href="https://fonts.googleapis.com">` and `<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>` in `<head>` before the font import. Consider self-hosting fonts if performance testing reveals issues.

---

**R7 — SVG Icon Laser Trace**
The laser trace effect requires SVG icons with explicit `<path>` elements that have measurable path lengths for `stroke-dasharray`/`stroke-dashoffset`. Icon font libraries (icon fonts using `<i>` tags) will NOT work for this effect.

Mitigation: Isla must use inline SVG elements or `<img src="icon.svg">` with CSS that can target internal SVG paths. Using `<img>` for SVGs prevents CSS path targeting — inline SVG is required for this effect. Each treatment must have a custom inline SVG icon designed specifically for the laser-trace effect.

---

**R8 — `.htaccess` HTTPS Redirect vs Fasthosts SSL Setup**
The HTTPS redirect in `.htaccess` assumes SSL is active on the Fasthosts account. If SSL is not yet enabled when the redirect is deployed, the site will redirect to an HTTPS URL that doesn't exist, locking out visitors.

Mitigation: Document in `DEPLOYMENT_GUIDE.md` that SSL must be enabled in the Fasthosts control panel BEFORE the `.htaccess` HTTPS redirect is uploaded. Ravi should provide the redirect commented out by default, with a clear comment saying when to uncomment it.

---

**R9 — Aurora Animation Performance on Low-End Devices**
The `aurora-drift` animation runs continuously. On low-end Android devices with limited GPU resources, continuous CSS animations on large pseudo-elements can drain battery and cause thermal throttling.

Mitigation: Isla should use `prefers-reduced-motion` media query to disable or simplify all animations (aurora-drift, beam-sweep, rotate-rainbow, icon-pulse) for users who have enabled reduced motion in their OS accessibility settings. This is both a performance win and an accessibility requirement.

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

**R10 — Consistent Navigation/Footer Across 13 Pages**
With no templating engine, navigation and footer markup must be manually kept in sync across 13 HTML files. A change to nav links means editing 13 files.

Mitigation: Atlas recommends that Isla writes the navigation and footer as the very first thing, tests them, and then uses find-and-replace or careful copy-paste for all subsequent pages. All nav and footer sections must be clearly delimited with HTML comments `<!-- NAV START -->` / `<!-- NAV END -->` to make bulk updates easy. Morgan should note this as a maintenance consideration in `CONTENT_GUIDE.md`.

---

## APPENDIX A — Frequently Misquoted Business Details

The following details must be correct on every page, every time. These are the single source of truth.

- **Phone:** 07301 123434
- **Email:** info@thelaserroomstratford.co.uk
- **Address:** The Mansley Business Centre, Timothys Bridge Road, Stratford Enterprise Park, Stratford-upon-Avon, Warwickshire, CV37 9NQ
- **Hours Mon–Fri:** 9AM – 6PM
- **Hours Sat–Sun:** 11AM – 4PM
- **Facebook:** https://www.facebook.com/The-Laser-Room-104945005289284
- **Instagram:** https://www.instagram.com/thelaserroomstratforduponavon
- **Referral offer:** 10% off for the referring client AND their friend
- **Parking:** Free parking space outside during appointments

---

## APPENDIX B — Homepage Copy Reference

| Element | Copy |
|---------|------|
| Hero H1 | "Reveal Your Smoothest Skin" |
| Hero subheading | "Premium medical-grade laser treatments in the heart of Stratford-upon-Avon. FDA-approved technology. Free consultation included." |
| Primary CTA | "Book Free Consultation" |
| Secondary CTA | "Explore Treatments" |
| Why Choose Us H2 | "Where Science Meets Beauty" |
| Referral copy | "Love your results? Share the love — refer a friend and you both receive 10% off your next treatment." |
| Trust badges | FDA Approved · CE Certified · Free Consultation · All Skin Types · Men & Women · Free Parking |

---

*Atlas — Stage 1 complete.*
*Awaiting Morgan's approval before any code is written.*
