-- Round 21 (Phase 5): profile change requests (year level and/or student status).
-- Safe to run more than once. Existing rows keep their values: every current student
-- starts as Regular, and every old year-level request keeps its year change.

-- Regular students see materials for their own year level; Irregular students see every
-- year level of their own program.
ALTER TABLE students ADD COLUMN IF NOT EXISTS student_status VARCHAR(20) NOT NULL DEFAULT 'Regular';
ALTER TABLE students DROP CONSTRAINT IF EXISTS chk_student_status;
ALTER TABLE students ADD CONSTRAINT chk_student_status CHECK (student_status IN ('Regular', 'Irregular'));

-- A request can now change the year level, the status, or both.
ALTER TABLE year_level_requests ALTER COLUMN requested_year_level DROP NOT NULL;
ALTER TABLE year_level_requests ADD COLUMN IF NOT EXISTS current_status VARCHAR(20);
ALTER TABLE year_level_requests ADD COLUMN IF NOT EXISTS requested_status VARCHAR(20);
-- What the student sent as proof: 'id' (front + back of the ID) or 'cor' (Certificate of Registration).
ALTER TABLE year_level_requests ADD COLUMN IF NOT EXISTS proof_type VARCHAR(10) NOT NULL DEFAULT 'id';
ALTER TABLE year_level_requests DROP CONSTRAINT IF EXISTS chk_request_change;
ALTER TABLE year_level_requests ADD CONSTRAINT chk_request_change CHECK (
  (requested_year_level IS NOT NULL OR requested_status IS NOT NULL)
  AND (requested_status IS NULL OR requested_status IN ('Regular', 'Irregular'))
  AND proof_type IN ('id', 'cor'));
