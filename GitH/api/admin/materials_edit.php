<?php
require_once __DIR__ . '/../config/bootstrap.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Invalid request method.', 405);

$in = jsonInput();
$id = (int)($in['id'] ?? 0);
if (!$id) respond(false, 'Material not specified.', 422);

$db = getDB();
$stmt = $db->prepare("SELECT id FROM instructional_materials WHERE id = ?");
$stmt->execute([$id]);
if (!$stmt->fetch()) respond(false, 'Material not found.', 404);

$fields = [];
$params = [];
foreach (['title','description','price'] as $f) {
    if (isset($in[$f])) { $fields[] = "$f = ?"; $params[] = $in[$f]; }
}
if (array_key_exists('subject_code', $in)) {
    $fields[] = "subject_code = ?"; $params[] = substr(trim((string)$in['subject_code']), 0, 30) ?: null;
}
if (array_key_exists('subject_title', $in)) {
    $fields[] = "subject_title = ?"; $params[] = cleanSubjectTitle($db, $in['subject_title']);
}
if (isset($in['year_levels'])) {
    $ym = tagMask($in['year_levels'], 5);
    if (!$ym) respond(false, 'Please tag at least one year level.', 422);
    $fields[] = "year_mask = ?";  $params[] = $ym;
    $fields[] = "year_level = ?"; $params[] = yearMaskLabel($ym);
}
if (isset($in['semesters'])) {
    $sm = tagMask($in['semesters'], 3);
    if (!$sm) respond(false, 'Please tick at least one term.', 422);
    $fields[] = "semester_mask = ?"; $params[] = $sm;
}
$programIds = array_key_exists('program_ids', $in) ? parseProgramIds($db, $in['program_ids']) : null;   // null = leave as is
if ($programIds !== null) { $fields[] = "department_id = NULL"; $fields[] = "program_id = NULL"; }
if (isset($in['non_body_pages'])) { $fields[] = "non_body_pages = ?"; $params[] = json_encode($in['non_body_pages']); }
if (isset($in['author_name']) && trim($in['author_name']) !== '') {
    $authorName = trim($in['author_name']);
    $stmt2 = $db->prepare("SELECT id FROM authors WHERE name = ?");
    $stmt2->execute([$authorName]);
    $authorId = $stmt2->fetchColumn();
    if (!$authorId) {
        $stmt2 = $db->prepare("INSERT INTO authors (name) VALUES (?) RETURNING id");
        $stmt2->execute([$authorName]);
        $authorId = (int)$stmt2->fetchColumn();
    }
    $fields[] = "author_id = ?"; $params[] = $authorId;
}
if (isset($in['status']) && in_array($in['status'], ['draft','published'], true)) { $fields[] = "status = ?"; $params[] = $in['status']; }

if (!$fields) respond(false, 'Nothing to update.', 422);

$params[] = $id;
$db->beginTransaction();
$stmt = $db->prepare("UPDATE instructional_materials SET " . implode(', ', $fields) . " WHERE id = ?");
$stmt->execute($params);
if ($programIds !== null) saveMaterialPrograms($db, $id, $programIds);
$db->commit();

respond(true, ['message' => 'Material updated successfully.']);
