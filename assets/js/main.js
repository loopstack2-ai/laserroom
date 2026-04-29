/**
 * The Laser Room Stratford — main.js
 * Pure vanilla JS, zero external dependencies.
 * Author: Isla (Frontend Agent)
 *
 * SECTIONS:
 *  1.  Navigation (sticky + mobile hamburger + active link)
 *  2.  Laser Beam Hero (dynamic beam injection)
 *  3.  Scroll Reveal (IntersectionObserver + stagger)
 *  4.  Magnetic Button Effect
 *  5.  Rainbow Glow — CSS @property fallback
 *  6.  Contact Form Handler
 *  7.  Smooth Scroll
 *  8.  Trust Badge Pulse Stagger
 *  9.  Treatment Card Tilt
 * 10.  Intersection-based Counter Animation
 * 11.  FAQ Accordion (single-open, CSS max-height driven)
 */

'use strict';

(function () {

  /* ============================================================
     HELPERS
     ============================================================ */

  /**
   * Return true if the user prefers reduced motion.
   */
  function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  /**
   * Hero video — pause if reduced motion is preferred.
   */
  (function initHeroVideo() {
    var video = document.querySelector('.hero-video');
    if (!video) return;
    if (prefersReducedMotion()) {
      video.pause();
      video.removeAttribute('autoplay');
    }
  }());

  /**
   * Return true if the primary pointer is fine (mouse/stylus, not touch).
   */
  function isPointerFine() {
    return window.matchMedia('(pointer: fine)').matches;
  }

  /**
   * Clamp a number between min and max.
   */
  function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
  }


  /* ============================================================
     SECTION 1 — NAVIGATION
     Sticky nav: transparent → frosted glass on scroll > 50px.
     Mobile hamburger: toggle open state / animate to X.
     Close mobile menu on link click.
     Active link based on current page filename.
     ============================================================ */

  function initNavigation() {
    var nav = document.querySelector('.nav');
    if (!nav) return;

    var hamburger   = nav.querySelector('.nav-hamburger');
    var mobileMenu  = nav.querySelector('.nav-mobile');
    var mobileLinks = nav.querySelectorAll('.nav-mobile .nav-link');

    /* --- Sticky / scrolled state -------------------------------- */
    function onScroll() {
      if (window.scrollY > 50) {
        nav.classList.add('scrolled');
      } else {
        nav.classList.remove('scrolled');
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on load in case page is already scrolled

    /* --- Hamburger toggle --------------------------------------- */
    if (hamburger && mobileMenu) {
      hamburger.addEventListener('click', function () {
        var isOpen = hamburger.classList.toggle('open');
        mobileMenu.classList.toggle('open', isOpen);
        document.body.classList.toggle('nav-open', isOpen);
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });

      /* Close on mobile nav link click */
      mobileLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          hamburger.classList.remove('open');
          mobileMenu.classList.remove('open');
          document.body.classList.remove('nav-open');
          hamburger.setAttribute('aria-expanded', 'false');
        });
      });
    }

    /* --- Active link highlighting ------------------------------ */
    var currentPage = window.location.pathname.split('/').pop() || 'index.html';
    var allNavLinks = nav.querySelectorAll('.nav-link');

    allNavLinks.forEach(function (link) {
      var href = link.getAttribute('href') || '';
      var linkPage = href.split('/').pop().split('#')[0];

      if (
        linkPage === currentPage ||
        (currentPage === '' && (linkPage === 'index.html' || linkPage === ''))
      ) {
        link.classList.add('active');
      } else {
        link.classList.remove('active');
      }
    });
  }


  /* ============================================================
     SECTION 2 — LASER BEAM HERO
     Inject 5–7 .laser-beam divs into .hero on page load.
     Each beam gets random position, delay, duration, and colour.
     ============================================================ */

  function initLaserBeams() {
    var hero = document.querySelector('.hero');
    if (!hero) return;
    if (prefersReducedMotion()) return;

    var colourVariants = [
      'laser-beam--violet',
      'laser-beam--teal',
      'laser-beam--pink',
      'laser-beam--indigo',
      'laser-beam--sky',
    ];

    var count = Math.floor(Math.random() * 3) + 5; // 5–7

    for (var i = 0; i < count; i++) {
      var beam = document.createElement('div');
      beam.className = 'laser-beam ' + colourVariants[i % colourVariants.length];

      var leftPct           = (Math.random() * 80 + 10).toFixed(1);  // 10%–90%
      var animDelaySec      = (Math.random() * 6).toFixed(2);        // 0–6s
      var animDurationSec   = (Math.random() * 6 + 6).toFixed(2);    // 6–12s

      beam.style.left              = leftPct + '%';
      beam.style.animationDelay    = animDelaySec + 's';
      beam.style.animationDuration = animDurationSec + 's';

      hero.appendChild(beam);
    }
  }


  /* ============================================================
     SECTION 3 — SCROLL REVEAL
     IntersectionObserver watches [data-reveal] elements.
     Adds class "revealed" when element enters viewport.
     Children with [data-reveal-stagger] get index × 100ms delay.
     ============================================================ */

  function initScrollReveal() {
    if (!('IntersectionObserver' in window)) {
      /* Graceful degradation — just show everything */
      document.querySelectorAll('[data-reveal]').forEach(function (el) {
        el.classList.add('revealed');
      });
      return;
    }

    if (prefersReducedMotion()) {
      document.querySelectorAll('[data-reveal]').forEach(function (el) {
        el.classList.add('revealed');
      });
      return;
    }

    /* Activate CSS hiding ONLY now that JS is confirmed running */
    document.documentElement.classList.add('js-reveal-ready');

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;

          var el = entry.target;
          el.classList.add('revealed');

          /* Stagger direct children that carry [data-reveal-stagger] */
          var staggerChildren = el.querySelectorAll('[data-reveal-stagger]');
          staggerChildren.forEach(function (child, idx) {
            child.style.transitionDelay = (idx * 100) + 'ms';
            child.classList.add('revealed');
          });

          observer.unobserve(el);
        });
      },
      { threshold: 0.05 }
    );

    document.querySelectorAll('[data-reveal]').forEach(function (el) {
      observer.observe(el);
    });
  }


  /* ============================================================
     SECTION 4 — MAGNETIC BUTTON EFFECT
     Desktop only (pointer: fine).
     .btn-primary elements shift slightly toward cursor on mousemove.
     Spring back to origin on mouseleave.
     ============================================================ */

  function initMagneticButtons() {
    if (!isPointerFine()) return;

    var MAX_SHIFT = 12; // px

    document.querySelectorAll('.btn-primary').forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var rect    = btn.getBoundingClientRect();
        var centerX = rect.left + rect.width  / 2;
        var centerY = rect.top  + rect.height / 2;

        var dx = clamp((e.clientX - centerX) * 0.35, -MAX_SHIFT, MAX_SHIFT);
        var dy = clamp((e.clientY - centerY) * 0.35, -MAX_SHIFT, MAX_SHIFT);

        btn.style.transform  = 'translate(' + dx + 'px, ' + dy + 'px)';
        btn.style.transition = 'transform 0.1s ease';
      });

      btn.addEventListener('mouseleave', function () {
        btn.style.transform  = 'translate(0, 0)';
        btn.style.transition = 'transform 0.4s cubic-bezier(0.23, 1, 0.32, 1)';
      });
    });
  }


  /* ============================================================
     SECTION 5 — RAINBOW GLOW — CSS @property FALLBACK
     If CSS.registerProperty is NOT supported (Safari < 16.4):
       — add class "no-css-houdini" to <html>
       — JS-driven hue-rotate on .rainbow-glow elements via rAF
     ============================================================ */

  function initRainbowGlowFallback() {
    var supported = (typeof CSS !== 'undefined') &&
                    (typeof CSS.registerProperty === 'function');

    if (supported) return; // CSS handles the animation natively

    document.documentElement.classList.add('no-css-houdini');

    var elements = document.querySelectorAll('.rainbow-glow');
    if (!elements.length) return;
    if (prefersReducedMotion()) return;

    var hue       = 0;
    var lastTime  = null;
    var SPEED     = 60; // degrees per second

    function tick(timestamp) {
      if (lastTime === null) lastTime = timestamp;
      var delta = timestamp - lastTime;
      lastTime  = timestamp;

      hue = (hue + SPEED * delta / 1000) % 360;

      elements.forEach(function (el) {
        el.style.filter = 'hue-rotate(' + hue.toFixed(1) + 'deg)';
      });

      requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
  }


  /* ============================================================
     SECTION 6 — CONTACT FORM HANDLER
     Target #contact-form.
     POST to contact.php with fetch().
     Success: hide form, show #form-success.
     Error 422: show field-level or general error in #form-error.
     Network failure: show friendly message in #form-error.
     ============================================================ */

  function initContactForm() {
    var form = document.getElementById('contact-form');
    if (!form) return;

    var submitBtn    = form.querySelector('[type="submit"]');
    var successEl    = document.getElementById('form-success');
    var errorEl      = document.getElementById('form-error');

    function setLoading(isLoading) {
      if (!submitBtn) return;
      submitBtn.disabled = isLoading;
      submitBtn.setAttribute('aria-busy', isLoading ? 'true' : 'false');
      if (isLoading) {
        submitBtn.dataset.originalText = submitBtn.textContent;
        submitBtn.textContent = 'Sending…';
      } else {
        if (submitBtn.dataset.originalText) {
          submitBtn.textContent = submitBtn.dataset.originalText;
        }
      }
    }

    function showError(message) {
      if (!errorEl) return;
      errorEl.textContent = message;
      errorEl.classList.add('visible');
    }

    function hideMessages() {
      if (successEl) successEl.classList.remove('visible');
      if (errorEl)   errorEl.classList.remove('visible');
    }

    function clearFieldErrors() {
      form.querySelectorAll('.form-field.error').forEach(function (field) {
        field.classList.remove('error');
      });
    }

    function markFieldError(fieldName) {
      var input = form.querySelector('[name="' + fieldName + '"]');
      if (!input) return;
      var formField = input.closest('.form-field');
      if (formField) formField.classList.add('error');
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      hideMessages();
      clearFieldErrors();

      /* Collect fields */
      var fields = {
        name:                    (form.querySelector('[name="name"]')                    || {}).value || '',
        phone:                   (form.querySelector('[name="phone"]')                   || {}).value || '',
        email:                   (form.querySelector('[name="email"]')                   || {}).value || '',
        treatment_interest:      (form.querySelector('[name="treatment_interest"]')      || {}).value || '',
        message:                 (form.querySelector('[name="message"]')                 || {}).value || '',
        preferred_contact_time:  (form.querySelector('[name="preferred_contact_time"]')  || {}).value || '',
        website:                 (form.querySelector('[name="website"]')                 || {}).value || '',
      };

      /* URL-encode the body */
      var body = Object.keys(fields).map(function (key) {
        return encodeURIComponent(key) + '=' + encodeURIComponent(fields[key]);
      }).join('&');

      setLoading(true);

      fetch('contact.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    body,
      })
        .then(function (response) {
          if (response.ok) {
            return response.json().then(function (data) {
              if (data && data.success) {
                /* Hide form, show success */
                form.style.display = 'none';
                if (successEl) successEl.classList.add('visible');
              } else {
                showError(
                  (data && data.message) ||
                  'Something went wrong. Please try again.'
                );
              }
            });
          } else if (response.status === 422) {
            return response.json().then(function (data) {
              var message = 'Please check the highlighted fields and try again.';

              if (data && data.errors) {
                Object.keys(data.errors).forEach(function (fieldName) {
                  markFieldError(fieldName);
                });
                if (data.message) message = data.message;
              } else if (data && data.message) {
                message = data.message;
              }

              showError(message);
            });
          } else {
            showError('An unexpected error occurred. Please call us directly or try again later.');
          }
        })
        .catch(function () {
          showError(
            'We couldn\'t send your message — please check your connection and try again, ' +
            'or call us directly.'
          );
        })
        .finally(function () {
          setLoading(false);
        });
    });
  }


  /* ============================================================
     SECTION 7 — SMOOTH SCROLL
     Intercept all <a href="#..."> anchor clicks.
     Smooth scroll to target with 80px offset for sticky nav.
     ============================================================ */

  function initSmoothScroll() {
    document.addEventListener('click', function (e) {
      var target = e.target.closest('a[href^="#"]');
      if (!target) return;

      var hash = target.getAttribute('href');
      if (!hash || hash === '#') return;

      var destination;
      try {
        destination = document.querySelector(hash);
      } catch (_) {
        return;
      }

      if (!destination) return;

      e.preventDefault();

      var NAV_OFFSET = 80;
      var top = destination.getBoundingClientRect().top + window.scrollY - NAV_OFFSET;

      window.scrollTo({
        top:      Math.max(0, top),
        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
      });

      /* Update URL hash without jumping */
      if (window.history && window.history.pushState) {
        window.history.pushState(null, '', hash);
      }
    });
  }


  /* ============================================================
     SECTION 8 — TRUST BADGE PULSE STAGGER
     Apply staggered animation-delay to .trust-badge items
     so they animate in one by one (index × 150ms).
     ============================================================ */

  function initTrustBadgeStagger() {
    var badges = document.querySelectorAll('.trust-badge');
    if (!badges.length) return;

    badges.forEach(function (badge, idx) {
      badge.style.animationDelay = (idx * 150) + 'ms';
    });
  }


  /* ============================================================
     SECTION 9 — TREATMENT CARD TILT
     Desktop only.
     .treatment-card elements get subtle 3D tilt on mousemove.
     Max ±8deg on X and Y axes.
     Reset on mouseleave with transition.
     ============================================================ */

  function initCardTilt() {
    if (!isPointerFine()) return;

    var MAX_DEG = 8;

    document.querySelectorAll('.treatment-card').forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var rect    = card.getBoundingClientRect();
        var centerX = rect.left + rect.width  / 2;
        var centerY = rect.top  + rect.height / 2;

        var rotateY =  clamp(((e.clientX - centerX) / (rect.width  / 2)) * MAX_DEG, -MAX_DEG, MAX_DEG);
        var rotateX = -clamp(((e.clientY - centerY) / (rect.height / 2)) * MAX_DEG, -MAX_DEG, MAX_DEG);

        card.style.transform  = 'perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
        card.style.transition = 'transform 0.1s ease';
      });

      card.addEventListener('mouseleave', function () {
        card.style.transform  = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
        card.style.transition = 'transform 0.5s cubic-bezier(0.23, 1, 0.32, 1)';
      });
    });
  }


  /* ============================================================
     SECTION 10 — INTERSECTION-BASED COUNTER ANIMATION
     Elements with [data-count-to] animate from 0 to target value
     over 1.5s using easeOutQuart when they scroll into view.
     ============================================================ */

  function initCounterAnimation() {
    var counterEls = document.querySelectorAll('[data-count-to]');
    if (!counterEls.length) return;

    if (prefersReducedMotion()) {
      counterEls.forEach(function (el) {
        el.textContent = el.getAttribute('data-count-to');
      });
      return;
    }

    function easeOutQuart(t) {
      return 1 - Math.pow(1 - t, 4);
    }

    function animateCounter(el) {
      var target    = parseFloat(el.getAttribute('data-count-to')) || 0;
      var suffix    = el.getAttribute('data-count-suffix') || '';
      var prefix    = el.getAttribute('data-count-prefix') || '';
      var duration  = 1500; // ms
      var startTime = null;
      var isFloat   = target % 1 !== 0;

      function step(timestamp) {
        if (!startTime) startTime = timestamp;
        var elapsed  = timestamp - startTime;
        var progress = Math.min(elapsed / duration, 1);
        var eased    = easeOutQuart(progress);
        var current  = target * eased;

        el.textContent = prefix + (isFloat ? current.toFixed(1) : Math.round(current)) + suffix;

        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = prefix + (isFloat ? target.toFixed(1) : target) + suffix;
        }
      }

      requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
      counterEls.forEach(function (el) {
        el.textContent = el.getAttribute('data-count-to');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        });
      },
      { threshold: 0.4 }
    );

    counterEls.forEach(function (el) {
      observer.observe(el);
    });
  }


  /* ============================================================
     SECTION 11 — FAQ ACCORDION
     Toggle open/close on .faq-question button click.
     Only one item open at a time (accordion behaviour).
     ============================================================ */

  function initFaqAccordion() {
    var faqItems = document.querySelectorAll('.faq-item');
    if (!faqItems.length) return;

    faqItems.forEach(function (item) {
      var question = item.querySelector('.faq-question');
      if (!question) return;

      question.addEventListener('click', function () {
        var isOpen = item.classList.contains('open');

        /* Close all items */
        faqItems.forEach(function (other) {
          other.classList.remove('open');
          var q = other.querySelector('.faq-question');
          if (q) q.setAttribute('aria-expanded', 'false');
        });

        /* If it wasn't open, open it */
        if (!isOpen) {
          item.classList.add('open');
          question.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }


  /* ============================================================
     INIT — run all modules on DOMContentLoaded
     ============================================================ */

  function init() {
    initNavigation();
    initLaserBeams();
    initScrollReveal();
    initMagneticButtons();
    initRainbowGlowFallback();
    initContactForm();
    initSmoothScroll();
    initTrustBadgeStagger();
    initCardTilt();
    initCounterAnimation();
    initFaqAccordion();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
