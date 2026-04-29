-- ============================================================
-- The Laser Room Stratford — Booking System
-- setup.sql  (PostgreSQL / Supabase)
--
-- Run this once in the Supabase SQL editor:
--   supabase.com → your project → SQL Editor → New query → paste → Run
-- ============================================================


-- ─── bookings ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS bookings (
  id                    BIGSERIAL        PRIMARY KEY,
  booking_ref           VARCHAR(20)      NOT NULL UNIQUE,
  name                  VARCHAR(100)     NOT NULL,
  email                 VARCHAR(254)     NOT NULL,
  phone                 VARCHAR(30)      NOT NULL,
  notes                 TEXT             NULL,
  duration              SMALLINT         NOT NULL CHECK (duration IN (15, 30, 45, 60)),
  appointment_date      DATE             NOT NULL,
  appointment_time      TIME             NOT NULL,
  appointment_end       TIME             NOT NULL,
  status                VARCHAR(20)      NOT NULL DEFAULT 'pending'
                          CHECK (status IN ('pending', 'confirmed', 'cancelled')),
  stripe_session_id     VARCHAR(250)     NULL,
  stripe_payment_intent VARCHAR(250)     NULL,
  deposit_paid          DECIMAL(6,2)     NOT NULL DEFAULT 0.00,
  cancelled_reason      TEXT             NULL,
  created_at            TIMESTAMPTZ      NOT NULL DEFAULT NOW(),
  updated_at            TIMESTAMPTZ      NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_bookings_date         ON bookings (appointment_date);
CREATE INDEX IF NOT EXISTS idx_bookings_status       ON bookings (status);
CREATE INDEX IF NOT EXISTS idx_bookings_email        ON bookings (email);
CREATE INDEX IF NOT EXISTS idx_bookings_stripe_sess  ON bookings (stripe_session_id);

-- Auto-update updated_at on every row change
CREATE OR REPLACE FUNCTION set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
  NEW.updated_at = NOW();
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_bookings_updated_at ON bookings;
CREATE TRIGGER trg_bookings_updated_at
  BEFORE UPDATE ON bookings
  FOR EACH ROW EXECUTE FUNCTION set_updated_at();


-- ─── availability ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS availability (
  id           BIGSERIAL    PRIMARY KEY,
  day_of_week  SMALLINT     NOT NULL UNIQUE CHECK (day_of_week BETWEEN 0 AND 6),
  is_active    BOOLEAN      NOT NULL DEFAULT TRUE,
  start_time   TIME         NOT NULL,
  end_time     TIME         NOT NULL
);

-- Default schedule: Mon–Fri 09:00–19:00, Sun 10:00–16:00, Sat closed
INSERT INTO availability (day_of_week, is_active, start_time, end_time) VALUES
  (0, TRUE,  '10:00', '16:00'),  -- Sunday
  (1, TRUE,  '09:00', '19:00'),  -- Monday
  (2, TRUE,  '09:00', '19:00'),  -- Tuesday
  (3, TRUE,  '09:00', '19:00'),  -- Wednesday
  (4, TRUE,  '09:00', '19:00'),  -- Thursday
  (5, TRUE,  '09:00', '19:00'),  -- Friday
  (6, FALSE, '09:00', '17:00')   -- Saturday (inactive)
ON CONFLICT (day_of_week) DO NOTHING;


-- ─── blocked_dates ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS blocked_dates (
  id           BIGSERIAL   PRIMARY KEY,
  blocked_date DATE        NOT NULL UNIQUE,
  reason       VARCHAR(200) NULL,
  created_at   TIMESTAMPTZ NOT NULL DEFAULT NOW()
);


-- ─── admin_settings ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_settings (
  id            BIGSERIAL   PRIMARY KEY,
  setting_key   VARCHAR(50) NOT NULL UNIQUE,
  setting_value TEXT        NOT NULL,
  updated_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

DROP TRIGGER IF EXISTS trg_admin_settings_updated_at ON admin_settings;
CREATE TRIGGER trg_admin_settings_updated_at
  BEFORE UPDATE ON admin_settings
  FOR EACH ROW EXECUTE FUNCTION set_updated_at();

-- IMPORTANT: After running this file, visit generate_password_hash.php on your server
-- to get the correct hash for your admin password, then UPDATE the row below.
INSERT INTO admin_settings (setting_key, setting_value) VALUES
  ('admin_password',  'REPLACE_WITH_HASH_FROM_generate_password_hash.php'),
  ('slot_buffer_mins','15'),
  ('deposit_amount',  '2500'),
  ('business_name',   'The Laser Room Stratford'),
  ('business_email',  'info@thelaserroomstratford.co.uk'),
  ('business_phone',  '07301 123434')
ON CONFLICT (setting_key) DO NOTHING;


-- ─── Row Level Security ───────────────────────────────────────────────────────
-- The PHP backend connects as the postgres (service) user which bypasses RLS.
-- Enable RLS on each table so anonymous/direct API access is blocked.

ALTER TABLE bookings       ENABLE ROW LEVEL SECURITY;
ALTER TABLE availability   ENABLE ROW LEVEL SECURITY;
ALTER TABLE blocked_dates  ENABLE ROW LEVEL SECURITY;
ALTER TABLE admin_settings ENABLE ROW LEVEL SECURITY;

-- No public policies: all access goes through the PHP backend using the
-- database password (service role), which bypasses RLS entirely.
-- If you ever add Supabase Auth or anon-key client access, add policies here.
