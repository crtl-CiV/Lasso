-- Round 19 (Phase 3): subject titles, so the Store can group materials by subject.
-- Adds one empty column; existing materials keep grouping by their subject code until a title is set.
-- No existing rows are changed. Safe to run more than once.
ALTER TABLE instructional_materials ADD COLUMN IF NOT EXISTS subject_title VARCHAR(120);
CREATE INDEX IF NOT EXISTS idx_materials_subject_title ON instructional_materials (LOWER(subject_title));
