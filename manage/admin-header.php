<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title ?? 'Admin') ?> — TLR Admin</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap">
  <style>
    /* ── Reset ────────────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    img, picture, svg { display: block; max-width: 100%; }
    input, button, textarea, select { font: inherit; }
    a { text-decoration: none; color: inherit; }
    button { cursor: pointer; background: none; border: none; }
    table { border-collapse: collapse; border-spacing: 0; }
    ul, ol { list-style: none; }

    /* ── Design tokens ────────────────────────────────────────── */
    :root {
      --brand-violet:   #c084fc;
      --brand-teal:     #38bdf8;
      --brand-gold:     #fbbf24;
      --bg-primary:     #0a0a0f;
      --bg-secondary:   #0f0f1a;
      --bg-card:        rgba(255, 255, 255, 0.04);
      --text-primary:   #f8f8ff;
      --text-secondary: #a8a8c0;
      --border:         rgba(255, 255, 255, 0.08);
      --border-hover:   rgba(192, 132, 252, 0.4);
      --sidebar-width:  240px;
      --font-display:   'Playfair Display', Georgia, serif;
      --font-body:      'DM Sans', system-ui, sans-serif;
      --radius-card:    16px;
      --radius-btn:     100px;
      --transition:     0.2s ease;
    }

    /* ── Body & layout ────────────────────────────────────────── */
    body.admin-body {
      background: var(--bg-primary);
      color: var(--text-primary);
      font-family: var(--font-body);
      min-height: 100vh;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    .admin-layout {
      display: flex;
      min-height: 100vh;
    }

    /* ── Sidebar ──────────────────────────────────────────────── */
    .admin-sidebar {
      width: var(--sidebar-width);
      min-height: 100vh;
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
      background: rgba(15, 15, 26, 0.95);
      border-right: 1px solid var(--border);
      backdrop-filter: blur(12px);
      display: flex;
      flex-direction: column;
      padding: 1.5rem 1rem;
      flex-shrink: 0;
    }

    .admin-logo {
      font-family: var(--font-display);
      font-size: 1.125rem;
      font-weight: 700;
      background: linear-gradient(135deg, #c084fc, #38bdf8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      padding: 0.25rem 0.75rem 1.25rem;
      letter-spacing: 0.01em;
    }

    .admin-nav {
      display: flex;
      flex-direction: column;
      gap: 0.125rem;
      flex: 1;
    }

    .admin-nav-link {
      display: block;
      padding: 0.625rem 0.75rem;
      border-radius: 10px;
      font-size: 0.875rem;
      font-weight: 400;
      color: var(--text-secondary);
      transition: background var(--transition), color var(--transition);
      white-space: nowrap;
    }

    .admin-nav-link:hover {
      background: rgba(192, 132, 252, 0.1);
      color: var(--brand-violet);
    }

    .admin-nav-link.active {
      background: rgba(192, 132, 252, 0.15);
      color: var(--brand-violet);
      font-weight: 500;
    }

    /* ── Main content ─────────────────────────────────────────── */
    .admin-main {
      flex: 1;
      padding: 2rem 2.5rem;
      overflow-y: auto;
      min-width: 0;
    }

    /* ── Page header ──────────────────────────────────────────── */
    .page-header {
      margin-bottom: 2rem;
    }

    .page-header h1 {
      font-family: var(--font-display);
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-primary);
    }

    .page-header p {
      color: var(--text-secondary);
      margin-top: 0.25rem;
      font-size: 0.9375rem;
    }

    /* ── Cards ────────────────────────────────────────────────── */
    .admin-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      backdrop-filter: blur(8px);
    }

    .admin-card h2 {
      font-family: var(--font-display);
      font-size: 1.125rem;
      font-weight: 600;
      margin-bottom: 1.25rem;
      color: var(--text-primary);
    }

    /* ── Stat grid (dashboard) ────────────────────────────────── */
    .stat-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.25rem;
      margin-bottom: 2rem;
    }

    .stat-number {
      font-family: var(--font-display);
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--brand-violet);
      line-height: 1.1;
      margin-bottom: 0.375rem;
    }

    .stat-label {
      color: var(--text-secondary);
      font-size: 0.8125rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    /* ── Table ────────────────────────────────────────────────── */
    .table-wrap {
      width: 100%;
      overflow-x: auto;
      border-radius: var(--radius-card);
      border: 1px solid var(--border);
    }

    .admin-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.875rem;
    }

    .admin-table thead {
      background: rgba(192, 132, 252, 0.06);
    }

    .admin-table th {
      padding: 0.875rem 1rem;
      text-align: left;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--brand-violet);
      white-space: nowrap;
    }

    .admin-table td {
      padding: 0.875rem 1rem;
      border-bottom: 1px solid var(--border);
      color: var(--text-primary);
      vertical-align: middle;
    }

    .admin-table tbody tr:last-child td {
      border-bottom: none;
    }

    .admin-table tbody tr:nth-child(even) {
      background: rgba(255, 255, 255, 0.02);
    }

    .admin-table tbody tr:hover {
      background: rgba(192, 132, 252, 0.05);
    }

    /* ── Status badges ────────────────────────────────────────── */
    .status-badge {
      display: inline-flex;
      align-items: center;
      padding: 0.25rem 0.625rem;
      border-radius: 100px;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.04em;
      text-transform: capitalize;
    }

    .status-confirmed {
      background: rgba(56, 189, 248, 0.15);
      color: #7dd3fc;
      border: 1px solid rgba(56, 189, 248, 0.25);
    }

    .status-pending {
      background: rgba(251, 191, 36, 0.15);
      color: #fde68a;
      border: 1px solid rgba(251, 191, 36, 0.25);
    }

    .status-cancelled {
      background: rgba(248, 113, 113, 0.1);
      color: #fca5a5;
      border: 1px solid rgba(248, 113, 113, 0.2);
    }

    /* ── Forms ────────────────────────────────────────────────── */
    .admin-form {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .admin-form .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    .admin-form .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
    }

    .admin-form label {
      font-size: 0.8125rem;
      font-weight: 500;
      color: var(--text-secondary);
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }

    .admin-form input,
    .admin-form select,
    .admin-form textarea {
      width: 100%;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text-primary);
      font-family: var(--font-body);
      font-size: 0.9375rem;
      padding: 0.6875rem 0.875rem;
      transition: border-color var(--transition);
      outline: none;
    }

    .admin-form input:focus,
    .admin-form select:focus,
    .admin-form textarea:focus {
      border-color: var(--brand-violet);
    }

    .admin-form select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23a8a8c0' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 0.875rem center;
      padding-right: 2.25rem;
    }

    .admin-form select option {
      background: var(--bg-secondary);
    }

    .admin-form textarea {
      resize: vertical;
      min-height: 80px;
    }

    .admin-form input[type="checkbox"] {
      width: auto;
      accent-color: var(--brand-violet);
      cursor: pointer;
    }

    /* ── Buttons ──────────────────────────────────────────────── */
    .admin-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.625rem 1.25rem;
      background: linear-gradient(135deg, #c084fc, #818cf8);
      color: #fff;
      font-family: var(--font-body);
      font-size: 0.875rem;
      font-weight: 600;
      border: none;
      border-radius: var(--radius-btn);
      cursor: pointer;
      letter-spacing: 0.03em;
      transition: opacity var(--transition), transform 0.15s ease;
      text-decoration: none;
      white-space: nowrap;
    }

    .admin-btn:hover {
      opacity: 0.88;
      transform: translateY(-1px);
    }

    .admin-btn:active {
      transform: translateY(0);
    }

    .admin-btn-secondary {
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid var(--border);
      color: var(--text-primary);
    }

    .admin-btn-secondary:hover {
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.15);
    }

    .admin-btn-danger {
      background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .admin-btn-sm {
      padding: 0.375rem 0.75rem;
      font-size: 0.8125rem;
    }

    /* ── Alerts ───────────────────────────────────────────────── */
    .alert {
      border-radius: 10px;
      padding: 0.875rem 1.125rem;
      font-size: 0.9rem;
      margin-bottom: 1.5rem;
    }

    .alert-success {
      background: rgba(52, 211, 153, 0.1);
      border: 1px solid rgba(52, 211, 153, 0.25);
      color: #6ee7b7;
    }

    .alert-error {
      background: rgba(248, 113, 113, 0.1);
      border: 1px solid rgba(248, 113, 113, 0.25);
      color: #fca5a5;
    }

    /* ── Pagination ───────────────────────────────────────────── */
    .pagination {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-top: 1.5rem;
      flex-wrap: wrap;
    }

    .page-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 8px;
      font-size: 0.875rem;
      color: var(--text-secondary);
      border: 1px solid var(--border);
      transition: all var(--transition);
    }

    .page-link:hover, .page-link.active {
      background: rgba(192, 132, 252, 0.15);
      color: var(--brand-violet);
      border-color: var(--border-hover);
    }

    .page-link.active {
      font-weight: 600;
      pointer-events: none;
    }

    /* ── Utility ──────────────────────────────────────────────── */
    .text-muted  { color: var(--text-secondary); }
    .text-violet { color: var(--brand-violet); }
    .text-teal   { color: var(--brand-teal); }
    .text-gold   { color: var(--brand-gold); }
    .mb-1 { margin-bottom: 0.5rem; }
    .mb-2 { margin-bottom: 1rem; }
    .mb-3 { margin-bottom: 1.5rem; }
    .mt-1 { margin-top: 0.5rem; }
    .mt-2 { margin-top: 1rem; }
    .mt-3 { margin-top: 1.5rem; }
    .actions-cell { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }

    /* ── Availability day grid ────────────────────────────────── */
    .avail-grid {
      display: flex;
      flex-direction: column;
      gap: 0.875rem;
    }

    .avail-row {
      display: grid;
      grid-template-columns: 1.5rem 120px 1fr 1fr;
      align-items: center;
      gap: 1rem;
    }

    .avail-day-name {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text-primary);
    }

    /* ── Mobile responsive ────────────────────────────────────── */
    @media (max-width: 768px) {
      .admin-sidebar {
        position: fixed;
        left: -100%;
        top: 0;
        z-index: 200;
        transition: left 0.3s ease;
        width: 260px;
      }

      .admin-sidebar.open {
        left: 0;
      }

      .admin-main {
        padding: 1.25rem 1rem;
      }

      .stat-grid {
        grid-template-columns: 1fr;
      }

      .admin-form .form-row {
        grid-template-columns: 1fr;
      }

      .avail-row {
        grid-template-columns: 1.5rem 100px 1fr 1fr;
        gap: 0.5rem;
      }

      /* Mobile hamburger */
      .mobile-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(15, 15, 26, 0.95);
        border-bottom: 1px solid var(--border);
        padding: 0.875rem 1rem;
        position: sticky;
        top: 0;
        z-index: 100;
      }

      .mobile-logo {
        font-family: var(--font-display);
        font-size: 1rem;
        font-weight: 700;
        background: linear-gradient(135deg, #c084fc, #38bdf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }

      .hamburger {
        display: flex;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
        padding: 4px;
      }

      .hamburger span {
        display: block;
        width: 22px;
        height: 2px;
        background: var(--text-secondary);
        border-radius: 2px;
        transition: all 0.2s ease;
      }

      .overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 150;
      }

      .overlay.visible {
        display: block;
      }
    }

    @media (min-width: 769px) {
      .mobile-header { display: none; }
      .overlay { display: none !important; }
    }
  </style>
</head>
<body class="admin-body">

  <!-- Mobile header (hamburger) -->
  <div class="mobile-header">
    <span class="mobile-logo">The Laser Room</span>
    <div class="hamburger" id="hamburger" role="button" aria-label="Open navigation" tabindex="0">
      <span></span><span></span><span></span>
    </div>
  </div>

  <div id="overlay" class="overlay"></div>

  <div class="admin-layout">
    <aside class="admin-sidebar" id="sidebar">
      <div class="admin-logo">The Laser Room</div>
      <nav class="admin-nav">
        <a href="/manage/dashboard.php" class="admin-nav-link <?= ($active_page ?? '') === 'dashboard' ? 'active' : '' ?>">
          📊 Dashboard
        </a>
        <a href="/manage/bookings.php" class="admin-nav-link <?= ($active_page ?? '') === 'bookings' ? 'active' : '' ?>">
          📅 Bookings
        </a>
        <a href="/manage/availability.php" class="admin-nav-link <?= ($active_page ?? '') === 'availability' ? 'active' : '' ?>">
          🕐 Availability
        </a>
        <a href="/manage/blocked-dates.php" class="admin-nav-link <?= ($active_page ?? '') === 'blocked-dates' ? 'active' : '' ?>">
          🚫 Blocked Dates
        </a>
        <a href="/manage/change-password.php" class="admin-nav-link <?= ($active_page ?? '') === 'change-password' ? 'active' : '' ?>">
          🔑 Change Password
        </a>
        <hr style="border-color:rgba(255,255,255,0.1); margin: 1rem 0;">
        <a href="/" class="admin-nav-link">← View Site</a>
        <a href="/manage/logout.php" class="admin-nav-link" style="color:#f87171;">Logout</a>
      </nav>
    </aside>

    <main class="admin-main">

  <script>
    (function() {
      var hamburger = document.getElementById('hamburger');
      var sidebar   = document.getElementById('sidebar');
      var overlay   = document.getElementById('overlay');

      function openNav() {
        sidebar.classList.add('open');
        overlay.classList.add('visible');
      }
      function closeNav() {
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
      }

      if (hamburger) {
        hamburger.addEventListener('click', openNav);
        hamburger.addEventListener('keydown', function(e) {
          if (e.key === 'Enter' || e.key === ' ') openNav();
        });
      }
      if (overlay) overlay.addEventListener('click', closeNav);
    })();
  </script>
