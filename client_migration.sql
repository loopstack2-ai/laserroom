-- Client Login System — The Laser Room Stratford
-- Run this in the Supabase SQL Editor AFTER setup.sql has been applied.
-- Safe to run multiple times (uses IF NOT EXISTS / DROP … IF EXISTS).

-- ── Clients table ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS clients (
    id            BIGSERIAL    PRIMARY KEY,
    first_name    VARCHAR(50)  NOT NULL,
    last_name     VARCHAR(50)  NOT NULL,
    email         VARCHAR(254) NOT NULL UNIQUE,
    phone         VARCHAR(30)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    updated_at    TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

-- set_updated_at() was created in setup.sql — reuse it here
DROP TRIGGER IF EXISTS set_clients_updated_at ON clients;
CREATE TRIGGER set_clients_updated_at
    BEFORE UPDATE ON clients
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();

-- Index for fast case-insensitive email lookups
CREATE INDEX IF NOT EXISTS idx_clients_email ON clients (lower(email));

-- ── Add client_id FK to bookings ──────────────────────────────────────────────
ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS client_id BIGINT NULL
        REFERENCES clients(id) ON DELETE SET NULL;

CREATE INDEX IF NOT EXISTS idx_bookings_client_id ON bookings (client_id);

-- ── Row Level Security ────────────────────────────────────────────────────────
ALTER TABLE clients ENABLE ROW LEVEL SECURITY;
-- No public policies — backend connects as postgres role and bypasses RLS
