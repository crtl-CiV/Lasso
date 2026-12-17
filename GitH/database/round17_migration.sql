-- Round 17 (Phase 1): Billing page — signed billings and admin amendments.
-- Safe to run more than once. Deletes no data.

-- Who signed the printed billing statement (paper step) and when, marked by an admin in LASSO.
-- Once signed, only an admin can cancel or change the billing.
ALTER TABLE billing_statements ADD COLUMN IF NOT EXISTS signed_by INT REFERENCES administrators(id);
ALTER TABLE billing_statements ADD COLUMN IF NOT EXISTS signed_at TIMESTAMPTZ;

-- Every admin change to a billing's materials: what was added/removed and the old and new totals.
-- The billing keeps its number, so the printed (signed) copy stays valid; the admin initials the correction on paper.
CREATE TABLE IF NOT EXISTS billing_amendments (
  id SERIAL PRIMARY KEY,
  billing_id INT NOT NULL REFERENCES billing_statements(id) ON DELETE CASCADE,
  admin_id INT REFERENCES administrators(id),
  added JSONB NOT NULL DEFAULT '[]',      -- [{"title": "...", "price": 150.00}]
  removed JSONB NOT NULL DEFAULT '[]',
  old_total NUMERIC(10,2) NOT NULL,
  new_total NUMERIC(10,2) NOT NULL,
  note TEXT,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_billing_amendments_billing ON billing_amendments (billing_id);
ALTER TABLE billing_amendments ENABLE ROW LEVEL SECURITY;   -- blocks the public Supabase API; LASSO's server login is unaffected
