<?php
// Subject titles already used on materials, for the upload/edit dropdown,
// each with the subject code most often paired with it (to pre-fill the code box).
require_once __DIR__ . '/../config/bootstrap.php';
requireAdmin();
$rows = getDB()->query("SELECT subject_title AS title,
                               (SELECT m2.subject_code FROM instructional_materials m2
                                 WHERE m2.subject_title = m.subject_title AND m2.subject_code IS NOT NULL
                                 GROUP BY m2.subject_code ORDER BY COUNT(*) DESC, m2.subject_code LIMIT 1) AS code,
                               COUNT(*) AS materials
                        FROM instructional_materials m
                        WHERE subject_title IS NOT NULL
                        GROUP BY subject_title
                        ORDER BY LOWER(subject_title)")->fetchAll();
foreach ($rows as &$r) $r['materials'] = (int)$r['materials'];
unset($r);
respond(true, ['subjects' => $rows]);
