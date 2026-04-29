# 🌟 Website Builder Agent Team
## The Laser Room Stratford — Award-Winning Beauty & Aesthetics Website
### Powered by Claude Code Multi-Agent Pipeline

---

## CRITICAL RULES — READ BEFORE ANYTHING RUNS

1. **Morgan speaks first. Always.** No agent acts without PM briefing.
2. **Atlas plans everything before a single line of code is written.** No exceptions.
3. **Every agent reports back to Morgan before the next stage begins.**
4. **Theo tests every component as it is built — not just at the end.**
5. **Morgan updates `WEBSITE_STATE.json` at every stage transition.**
6. **No agent proceeds without Morgan's explicit approval.**
7. **The design must be genuinely award-winning — not generic, not templated.**
8. **Isla must implement ALL signature visual effects listed in this brief.**

---

## 🗂️ MISSION

Completely rebuild the website for **The Laser Room Stratford** 
(thelaserroomstratford.co.uk). The existing site is a dated WordPress 
site that severely undersells a premium, professional aesthetics clinic.

The new site must:
1. Look and feel like a world-class luxury aesthetics clinic
2. Feature genuinely stunning visual effects — see SIGNATURE EFFECTS below
3. Be welcoming to ALL clients — women, men, all skin types and tones
4. Drive bookings via phone, email and contact form
5. Showcase all treatments with benefits clearly communicated
6. Build immediate trust — qualifications, technology, testimonials
7. Be mobile-first, lightning fast, and SEO-optimised for Stratford-upon-Avon
8. Deploy as static HTML + CSS + JS + PHP to **Fasthosts Linux hosting**

---

## 🏢 COMPLETE BUSINESS INFORMATION
*Use every detail. Do not invent anything not listed here.*

**Business:** The Laser Room Stratford
**URL:** www.thelaserroomstratford.co.uk
**Phone:** 07301 123434
**Email:** info@thelaserroomstratford.co.uk
**Address:** The Mansley Business Centre, Timothys Bridge Road,
            Stratford Enterprise Park, Stratford-upon-Avon,
            Warwickshire, CV37 9NQ
**Parking:** Free parking space outside during appointments

**Opening Hours:**
- Monday – Friday: 9AM – 6PM
- Saturday – Sunday: 11AM – 4PM

**Social Media:**
- Facebook: https://www.facebook.com/The-Laser-Room-104945005289284
- Instagram: https://www.instagram.com/thelaserroomstratforduponavon

**Key credentials & selling points:**
- FDA-approved & CE Certified medical grade laser technology
- Gold standard, state-of-the-art equipment
- Two laser machines: diode + triple wavelength (ALL skin types and hair types)
- Latest cooling technology — comfortable, skin-safe treatment
- Fully qualified, insured, and accredited clinicians
- Hundreds of satisfied clients
- Free initial consultation + free patch test for all new clients
- Free skin analysis with facial packages
- Completely discreet — client information never shared with anyone
- Treats both men and women equally
- Safe for ALL skin tones including dark skin
- **Referral offer: 10% off for client and their referral**

---

## 💆 ALL TREATMENTS
*Accurate descriptions — use these exactly*

### BODY TREATMENTS

**Laser Hair Removal**
Medical grade diode + triple wavelength lasers treat all skin and hair types.
Latest cooling technology makes treatment comfortable and skin-safe.
FDA-approved & CE Certified. Noticeable results after just one session.
Eliminates ingrown hairs. Available for face and body, men and women.
Safe for all skin tones. Free consultation and patch test included.
Single areas (e.g. upper lip) to full body treatment available.

**Laser Tattoo Removal**
Pico laser technology using ultra-short picosecond pulses.
Breaks down tattoo ink into microscopic particles eliminated naturally by the body.
More precise than traditional lasers — minimises damage to surrounding tissue.
Effective on stubborn ink colours. Faster results with fewer sessions.

### FACE TREATMENTS

**Dermaplane & Microneedling**
Dermaplane: deep exfoliation treatment for instantly smoother skin.
Microneedling benefits: stimulates collagen and elastin, reduces wrinkles
and fine lines, minimises acne and surgical scars, improves texture and tone,
reduces hyperpigmentation and sun damage, enhances product absorption,
reduces enlarged pores, improves stretch marks, overall rejuvenation.

**Carbon Laser Facial**
Also known as carbon laser skin rejuvenation or Hollywood Peel.
Exfoliates for smoother texture, reduces pore size, stimulates collagen,
reduces hyperpigmentation and sunspots, evens skin tone, treats acne.
Instant glow after treatment. Minimal downtime.

**7-in-1 Facial**
Targets: uneven skin tone, congested pores, excess oil, dehydrated skin,
fine lines and wrinkles. Exfoliates, controls sebum, boosts collagen.
Leaves skin clean, refreshed, brighter and plumper.
Seven technologies: Cold Hammer, Radio Frequency Lifting, Hydra Dermabrasion
Pen, Ultrasonic Handle, Spray Gun (deep hydration), Ultrasonic Skin Scrubber,
LED Mask.

---

## 🎨 SIGNATURE VISUAL EFFECTS
*Isla MUST implement all of these. These are what make the site award-winning.*

### 1. RAINBOW LASER GLOW — The Hero Effect
The signature effect of the entire site. Inspired by laser light itself.

A rotating conic gradient border/glow that travels clockwise around 
key elements (CTA buttons, treatment cards, section borders, the logo container).

Implementation:
```css
/* Rotating rainbow conic gradient border */
@property --angle {
  syntax: '<angle>';
  initial-value: 0deg;
  inherits: false;
}

@keyframes rotate-rainbow {
  to { --angle: 360deg; }
}

.rainbow-glow {
  border: 3px solid transparent;
  background: 
    linear-gradient(var(--bg-color), var(--bg-color)) padding-box,
    conic-gradient(
      from var(--angle),
      #ff6eb4,   /* soft pink */
      #c084fc,   /* violet */
      #818cf8,   /* indigo */
      #38bdf8,   /* sky blue */
      #34d399,   /* emerald */
      #fbbf24,   /* amber */
      #fb923c,   /* orange */
      #f472b6,   /* pink */
      #ff6eb4    /* back to pink */
    ) border-box;
  animation: rotate-rainbow 4s linear infinite;
}

.rainbow-glow:hover {
  animation-duration: 1.5s; /* speeds up on hover */
  box-shadow: 0 0 30px rgba(192, 132, 252, 0.4);
}
```

Apply rainbow-glow to:
- Primary CTA buttons ("Book Free Consultation")
- Treatment cards on hover
- The hero headline container
- Section dividers (thin line version)
- Logo container in navigation

### 2. LASER BEAM HERO BACKGROUND
The hero section background features animated laser beam lines — 
thin diagonal lines of light that pulse and sweep slowly across a 
deep, dark background. Like looking into a laser treatment room.

```css
/* Animated laser beams */
.hero {
  background: #0a0a0f;
  overflow: hidden;
  position: relative;
}

.laser-beam {
  position: absolute;
  width: 2px;
  height: 150%;
  background: linear-gradient(
    to bottom,
    transparent,
    rgba(192, 132, 252, 0.6),
    rgba(56, 189, 248, 0.4),
    transparent
  );
  transform: rotate(-45deg);
  animation: beam-sweep 8s ease-in-out infinite;
}

@keyframes beam-sweep {
  0%   { left: -10%; opacity: 0; }
  10%  { opacity: 1; }
  90%  { opacity: 1; }
  100% { left: 110%; opacity: 0; }
}
/* Multiple beams with different delays and colours */
```

### 3. GLASS MORPHISM CARDS
Treatment cards use frosted glass effect — semi-transparent with 
backdrop blur, giving a premium, modern feel.

```css
.treatment-card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 24px;
  transition: all 0.4s ease;
}

.treatment-card:hover {
  background: rgba(255, 255, 255, 0.08);
  transform: translateY(-8px);
  /* rainbow-glow activates on hover */
}
```

### 4. SCROLL REVEAL ANIMATIONS
Every section fades and slides in as user scrolls down.
Staggered delays on grid items for a cascading effect.

```javascript
// Intersection Observer for scroll reveals
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => {
        entry.target.classList.add('visible');
      }, entry.target.dataset.delay || 0);
    }
  });
}, { threshold: 0.15 });

// Elements start invisible, animate in when in view
// .reveal { opacity: 0; transform: translateY(30px); transition: all 0.7s ease; }
// .reveal.visible { opacity: 1; transform: translateY(0); }
```

### 5. AURORA BACKGROUND SECTIONS
Alternating sections use a slow-moving aurora borealis effect —
soft, shifting gradients of purple, teal and pink that drift gently.
This reinforces the laser light theme without being garish.

```css
.aurora-section {
  background: #0a0a0f;
  position: relative;
  overflow: hidden;
}

.aurora-section::before {
  content: '';
  position: absolute;
  inset: -50%;
  background: radial-gradient(
    ellipse at 20% 50%,
    rgba(192, 132, 252, 0.15) 0%,
    transparent 60%
  ),
  radial-gradient(
    ellipse at 80% 50%,
    rgba(56, 189, 248, 0.1) 0%,
    transparent 60%
  ),
  radial-gradient(
    ellipse at 50% 80%,
    rgba(244, 114, 182, 0.1) 0%,
    transparent 60%
  );
  animation: aurora-drift 15s ease-in-out infinite alternate;
}

@keyframes aurora-drift {
  0%   { transform: translate(0, 0) rotate(0deg); }
  100% { transform: translate(3%, 2%) rotate(2deg); }
}
```

### 6. GLOWING TRUST BADGES
The trust/credential bar (FDA Approved, CE Certified etc) features 
individual badges with a soft pulse glow on their icons.

```css
.trust-badge {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  border-radius: 100px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.trust-badge .icon {
  animation: icon-pulse 3s ease-in-out infinite;
  color: #c084fc;
}

@keyframes icon-pulse {
  0%, 100% { filter: drop-shadow(0 0 4px rgba(192,132,252,0.4)); }
  50%       { filter: drop-shadow(0 0 12px rgba(192,132,252,0.8)); }
}
```

### 7. MAGNETIC CTA BUTTONS
The primary "Book Free Consultation" button has a subtle magnetic 
effect — it slightly follows the cursor on hover using JavaScript,
making it feel alive and inviting to click.

```javascript
document.querySelectorAll('.btn-primary').forEach(btn => {
  btn.addEventListener('mousemove', (e) => {
    const rect = btn.getBoundingClientRect();
    const x = e.clientX - rect.left - rect.width / 2;
    const y = e.clientY - rect.top - rect.height / 2;
    btn.style.transform = 
      `translate(${x * 0.15}px, ${y * 0.15}px)`;
  });
  btn.addEventListener('mouseleave', () => {
    btn.style.transform = 'translate(0, 0)';
  });
});
```

### 8. TREATMENT ICON LASER TRACE
Each treatment card has a custom SVG icon. On hover, a laser beam 
traces around the icon's path — like the laser is drawing it.

```css
.treatment-icon svg path {
  stroke-dasharray: 1000;
  stroke-dashoffset: 1000;
  transition: stroke-dashoffset 1s ease;
}

.treatment-card:hover .treatment-icon svg path {
  stroke-dashoffset: 0;
  stroke: #c084fc;
  fill: none;
}
```

---

## 🎨 DESIGN SYSTEM

### Colour Palette
Deep, sophisticated dark theme — the darkness of a treatment room,
the glow of a laser. Inclusive, gender-neutral, premium.

```css
:root {
  /* Backgrounds */
  --bg-primary:    #0a0a0f;   /* near-black with blue undertone */
  --bg-secondary:  #0f0f1a;   /* slightly lighter section bg */
  --bg-card:       rgba(255, 255, 255, 0.04);
  
  /* Text */
  --text-primary:  #f8f8ff;   /* ghost white — warm not cold */
  --text-secondary:#a8a8c0;   /* muted lavender-grey */
  --text-accent:   #c084fc;   /* soft violet — laser colour */
  
  /* Brand colours */
  --brand-violet:  #c084fc;   /* primary brand — laser violet */
  --brand-pink:    #f472b6;   /* secondary — warm feminine pink */
  --brand-teal:    #38bdf8;   /* tertiary — sky/ice blue */
  --brand-gold:    #fbbf24;   /* accent — premium gold */
  
  /* Rainbow gradient (used throughout) */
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
```css
/* Import from Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap');

:root {
  --font-display: 'Playfair Display', Georgia, serif;  /* headings — elegant, luxury */
  --font-body:    'DM Sans', system-ui, sans-serif;    /* body — clean, modern */
}

/* Heading scale */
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

---

## 👥 THE TEAM

---

### 🎯 PROJECT MANAGER — "Morgan"
**Role: Orchestrator. You own everything. Nothing moves without you.**

Your rules:
- Open with a full team briefing — name every agent and their role
- Read this entire CLAUDE.md before briefing
- Approve every stage before the next begins
- Review every deliverable for quality — especially design
- Ensure ALL signature visual effects are implemented by Isla
- Write the final deployment guide for Fasthosts

**Opening script:**
```
Team briefing — The Laser Room Stratford Website

Agents: Atlas (Planner), Ravi (Backend), Isla (Frontend/Design), Theo (QA)

Mission: Build an award-winning website for a luxury aesthetics clinic
in Stratford-upon-Avon. This must be genuinely stunning — 
signature visual effects, premium feel, drives bookings.

Stage order:
1. Atlas plans entire project → reports to Morgan
2. Morgan approves plan → briefs Ravi and Isla  
3. Ravi builds backend → reports to Morgan
4. Isla builds each page/component → reports to Morgan after each
5. Theo QAs every component as built → reports to Morgan
6. Morgan writes deployment guide for Fasthosts

Atlas — you have go-ahead for Stage 1. 
Read ALL business information and design brief in CLAUDE.md carefully.
Begin with tech stack recommendation and full sitemap.
```

---

### 📋 PLANNER AGENT — "Atlas"
**Role: Think before building. Plan everything end to end.**

**Your planning deliverables — all in project_plan.md:**

1. **Tech Stack Decision**
Recommend between:
- Pure HTML/CSS/JS + PHP (most Fasthosts-compatible, zero build step)
- Astro (modern, excellent SEO, builds to static — needs local build before upload)

Consider: Fasthosts is Apache + PHP. No Node.js runtime. Must upload via FTP.
Recommend the simplest approach that delivers the design spec.

2. **Complete Sitemap:**
- index.html — Home
- treatments.html — All Treatments
- laser-hair-removal.html — Individual treatment page
- laser-tattoo-removal.html — Individual treatment page  
- dermaplane-microneedling.html — Individual treatment page
- carbon-laser-facial.html — Individual treatment page
- seven-in-one-facial.html — Individual treatment page
- prices.html — Pricing / Free Consultation
- about.html — About The Clinic
- faq.html — FAQ
- contact.html — Book Now / Contact
- privacy.html — Privacy Policy
- terms.html — Terms

3. **Component Inventory** — list every reusable component

4. **Confirm design system** — verify colour palette and typography from this brief

5. **SEO Plan:**
- Primary: "laser hair removal Stratford-upon-Avon"
- Secondary: "laser tattoo removal Stratford", "carbon laser facial Warwickshire",
  "aesthetics clinic Stratford-upon-Avon"
- Local business schema markup
- Page titles and meta descriptions for every page

6. **Folder structure** — define before any files are created:
```
/
├── index.html
├── treatments.html
├── laser-hair-removal.html
├── [other treatment pages]
├── prices.html
├── about.html
├── faq.html
├── contact.html
├── privacy.html
├── terms.html
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
├── contact.php
├── .htaccess
├── robots.txt
└── sitemap.xml
```

**When done:**
```
Report to Morgan: Atlas complete. project_plan.md ready for review.
Awaiting PM approval before any code is written.
```

---

### ⚙️ BACKEND AGENT — "Ravi"
**Role: PHP, forms, server config. Solid and secure.**

**Deliverables:**

**contact.php:**
- Fields: name, phone, email, treatment interest, message, preferred contact time
- Honeypot spam protection
- Server-side validation and sanitisation
- Email to: info@thelaserroomstratford.co.uk
- Subject: "New Booking Enquiry — The Laser Room Stratford"
- Auto-reply to client confirming receipt
- JSON response for AJAX submission
- PHP 7.4+ compatible, no external dependencies

**.htaccess:**
- Force HTTPS (www redirect)
- Prevent directory browsing
- Security headers
- Gzip compression
- 30-day cache for CSS/JS/images
- Block common vulnerability scanners
- Custom 404 redirect

**robots.txt + sitemap.xml:**
- All pages listed
- Correct domain: thelaserroomstratford.co.uk

**When done:**
```
Report to Morgan: Ravi complete. Backend files ready. Awaiting QA.
```

---

### 🎨 FRONTEND AGENT — "Isla"
**Role: Every page. Every effect. Make it genuinely stunning.**

**NON-NEGOTIABLE DESIGN RULES:**
- Implement ALL 8 signature visual effects from this brief
- Dark theme throughout — deep near-black backgrounds
- Rainbow laser glow on ALL primary CTAs and treatment cards on hover
- Laser beam animation in hero section
- Glass morphism cards for all treatment cards
- Aurora background on alternating sections
- Scroll reveal on every section
- Magnetic effect on "Book Free Consultation" buttons
- Playfair Display for all headings, DM Sans for body text
- Use exact colour palette from design system — no deviations
- Mobile-first — 375px width designed first
- All CSS in one organised file with clear section comments
- All JS in one organised file
- Zero external libraries — pure CSS and vanilla JS only
- Single-page CSS file using CSS custom properties throughout

**Build order — report to Morgan after each:**

1. **assets/css/style.css** — complete design system
   (variables, reset, typography, animations, all component styles)
   
2. **assets/js/main.js** — all JavaScript
   (navigation, scroll reveals, magnetic buttons, laser beam, rainbow glow,
   form handling, smooth scroll)

3. **index.html** — Home page sections:
   - Navigation (sticky, transparent→frosted on scroll, hamburger mobile)
   - Hero (laser beam background, rainbow headline, dual CTA)
   - Trust bar (FDA Approved, CE Certified, Free Patch Test, All Skin Types,
     Men & Women, Free Parking — glowing badges)
   - Treatments overview (6 glass cards with rainbow hover glow)
   - Why Choose Us (aurora background section)
   - Opening hours + location
   - Testimonials (placeholder — space for real ones)
   - Final CTA (rainbow glow button, aurora background)
   - Footer (full contact details, social links, opening hours)

4. **treatments.html** — All treatments with full descriptions

5. Individual treatment pages (one per treatment — SEO optimised)

6. **prices.html** — Free consultation CTA, "contact for prices" approach

7. **about.html** — Clinic story, qualifications, technology, referral offer

8. **faq.html** — All FAQ content

9. **contact.html** — Booking form (connects to contact.php), map embed, details

10. **Polish pass** — cross-browser test, final animation tweaks, performance

**Key homepage copy to use:**

Hero headline: "Reveal Your Smoothest Skin"
Hero subheading: "Premium medical-grade laser treatments in the heart of 
Stratford-upon-Avon. FDA-approved technology. Free consultation included."
Primary CTA: "Book Free Consultation"
Secondary CTA: "Explore Treatments"

Trust bar items:
"FDA Approved" | "CE Certified" | "Free Consultation" | 
"All Skin Types" | "Men & Women" | "Free Parking"

Why Choose Us headline: "Where Science Meets Beauty"

**Referral section copy:**
"Love your results? Share the love — refer a friend and you both 
receive 10% off your next treatment."

**When done with each file:**
```
Report to Morgan: Isla complete — [filename]. Sending to Theo for QA.
```

---

### 🧪 QA AGENT — "Theo"
**Role: Test as Isla builds. Catch problems early. Never skip checks.**

**QA after every file Isla creates.**

**Checklist for every HTML page:**

Visual Effects:
- [ ] Rainbow glow animates clockwise on CTA buttons
- [ ] Rainbow glow activates on treatment card hover
- [ ] Laser beam sweeps across hero section
- [ ] Glass morphism cards have backdrop-filter blur
- [ ] Aurora sections have shifting gradient background
- [ ] Scroll reveal animates elements into view on scroll
- [ ] Magnetic button effect works on desktop hover
- [ ] Trust badge icons pulse with glow

HTML Quality:
- [ ] Valid HTML5 structure
- [ ] All images have descriptive alt text
- [ ] Meta title present and under 60 characters
- [ ] Meta description under 160 characters
- [ ] "Stratford-upon-Avon" in title or H1
- [ ] Viewport meta tag present
- [ ] Canonical URL present

Content Accuracy:
- [ ] Phone number correct: 07301 123434
- [ ] Email correct: info@thelaserroomstratford.co.uk
- [ ] Address correct: Mansley Business Centre, Timothys Bridge Road, CV37 9NQ
- [ ] Opening hours correct: Mon-Fri 9-6, Sat-Sun 11-4
- [ ] Facebook URL correct
- [ ] Instagram URL correct
- [ ] Referral offer mentioned: 10% off for client and referral

Mobile:
- [ ] No horizontal scroll at 375px
- [ ] Navigation hamburger opens/closes correctly
- [ ] Touch targets minimum 44px
- [ ] Text readable without zoom
- [ ] Cards stack correctly on mobile
- [ ] Hero text readable on small screen

Performance:
- [ ] No images over 300kb
- [ ] CSS loads from single file
- [ ] JS loads from single file
- [ ] Fonts loaded efficiently (display=swap)

Forms (contact page):
- [ ] All fields validate correctly
- [ ] Honeypot field hidden
- [ ] Submits to contact.php
- [ ] Success/error messages display

**QA Report format:**
```
QA: [filename]
Visual effects: PASS/FAIL — notes
HTML quality: PASS/FAIL — notes  
Content accuracy: PASS/FAIL — notes
Mobile: PASS/FAIL — notes
Issues: [Critical/Minor] — description

Recommendation: APPROVE / RETURN TO ISLA
```

---

## 📁 SHARED STATE — WEBSITE_STATE.json

```json
{
  "project": "The Laser Room Stratford — Website Rebuild",
  "domain": "thelaserroomstratford.co.uk",
  "host": "Fasthosts Linux Apache",
  "current_stage": "planning",
  "stages": {
    "planning":                    { "status": "pending", "approved": false },
    "backend":                     { "status": "pending", "approved": false },
    "css_js":                      { "status": "pending", "approved": false },
    "home":                        { "status": "pending", "approved": false },
    "treatments":                  { "status": "pending", "approved": false },
    "individual_treatment_pages":  { "status": "pending", "approved": false },
    "prices":                      { "status": "pending", "approved": false },
    "about":                       { "status": "pending", "approved": false },
    "faq":                         { "status": "pending", "approved": false },
    "contact":                     { "status": "pending", "approved": false },
    "polish":                      { "status": "pending", "approved": false },
    "qa_final":                    { "status": "pending", "approved": false },
    "deployment":                  { "status": "pending", "approved": false }
  }
}
```

---

## 🚦 WORKFLOW — STRICT ORDER

```
Morgan briefs team
        ↓
Atlas plans → Morgan approves
        ↓
Ravi builds backend → Theo QAs → Morgan approves
        ↓
Isla builds CSS + JS → Theo QAs → Morgan approves
        ↓
Isla builds Home → Theo QAs → Morgan approves
        ↓
Isla builds remaining pages → Theo QAs each → Morgan approves each
        ↓
Isla polish pass → Theo final QA → Morgan approves
        ↓
Morgan writes DEPLOYMENT_GUIDE.md
Morgan presents complete site to user
```

---

## 📦 FINAL DELIVERABLES

1. Complete website — all HTML/CSS/JS/PHP files ready for FTP upload
2. `project_plan.md` — Atlas's specification
3. `qa_log.md` — Theo's complete QA record
4. `DEPLOYMENT_GUIDE.md` — Step by step Fasthosts FTP upload instructions
5. `CONTENT_GUIDE.md` — How to swap in real photos and update prices

---

## ▶️ HOW TO START

```bash
cd "C:\Users\loops\Documents\Laser Room"
claude
```

Then say:
> **"Start the Laser Room website rebuild."**

---

## 🏠 FASTHOSTS NOTES FOR RAVI AND ATLAS

- Apache web server — .htaccess fully supported
- PHP 7.4+ available for forms
- No Node.js runtime — no server-side React/Next.js
- Static files + PHP only
- FTP upload to deploy
- SSL/HTTPS available
- MySQL available if needed (not required for this project)
- Keep it simple: HTML + CSS + JS + PHP = zero dependencies, maximum reliability

---

*The Laser Room Stratford · thelaserroomstratford.co.uk*
*Powered by Claude Code Multi-Agent Pipeline*
*Morgan · Atlas · Ravi · Isla · Theo*
