-- Round 18 (Phase 2): Midyear term.
-- semester_mask gains bit 3 (value 4) = Midyear (Jun–Jul), so a material can be open in
-- 1st Semester (1), 2nd Semester (2), Midyear (4) or any mix of them (up to 7 = all terms).
-- Only the allowed range of the check changes. No existing rows are touched. Safe to run more than once.
ALTER TABLE instructional_materials DROP CONSTRAINT IF EXISTS chk_semester_mask;
ALTER TABLE instructional_materials ADD CONSTRAINT chk_semester_mask CHECK (semester_mask BETWEEN 1 AND 7);
