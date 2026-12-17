<?php
require_once __DIR__ . '/../config/bootstrap.php';
$user = requireStudent();
$db = getDB();

$stmt = $db->prepare('SELECT year_level, student_status FROM students WHERE id = ?');
$stmt->execute([$user['id']]);
$cur = $stmt->fetch();

$stmt = $db->prepare("SELECT requested_year_level, requested_status, proof_type, status, review_note, created_at, reviewed_at
                       FROM year_level_requests WHERE student_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$user['id']]);

respond(true, ['current_year_level' => $cur['year_level'], 'current_status' => $cur['student_status'], 'latest_request' => $stmt->fetch() ?: null]);
