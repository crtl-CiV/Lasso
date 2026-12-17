<?php
// =========================================================
// LASSO — Purchase history archive.
// Every paid (approved) billing, kept for good, grouped by academic year and term.
// Filters (all optional): academic_year, semester (term), department_id (College),
// program_id (Program) — the buyer's college/program — and q (student name,
// student ID, billing code or OR number).
// =========================================================
require_once __DIR__ . '/../config/bootstrap.php';
requireAdmin();
$db = getDB();

$ay   = trim($_GET['academic_year'] ?? '');
$term = trim($_GET['semester'] ?? '');
$dept = (int)($_GET['department_id'] ?? 0);
$prog = (int)($_GET['program_id'] ?? 0);
$q    = trim($_GET['q'] ?? '');
const ARCHIVE_LIMIT = 2000;

$where = "b.status = 'paid'";
$params = [];
if ($ay !== '')   { $where .= " AND b.academic_year = ?"; $params[] = $ay; }
if ($term !== '') { $where .= " AND b.semester = ?";      $params[] = $term; }
if ($dept > 0)    { $where .= " AND s.department_id = ?"; $params[] = $dept; }
if ($prog > 0)    { $where .= " AND s.program_id = ?";    $params[] = $prog; }
if ($q !== '') {
    $where .= " AND (s.full_name ILIKE ? OR s.student_id_number ILIKE ? OR b.billing_code ILIKE ? OR b.receipt_number ILIKE ?)";
    array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
}
// newest term first: academic year, then Midyear > 2nd > 1st within a year
$termOrder = "CASE b.semester WHEN 'Midyear' THEN 3 WHEN '2nd Semester' THEN 2 WHEN '1st Semester' THEN 1 ELSE 0 END";

$st = $db->prepare("SELECT b.id, b.billing_code, b.academic_year, b.semester, b.total_amount, b.receipt_number,
                           COALESCE(b.confirmed_at, b.created_at) AS paid_at,
                           s.full_name AS student_name, s.student_id_number, s.year_level,
                           d.name AS college, p.name AS program, a.full_name AS approved_by,
                           (SELECT COUNT(*) FROM billing_amendments ba WHERE ba.billing_id = b.id) AS amendments,
                           (SELECT json_agg(json_build_object('title', m.title, 'code', m.subject_code, 'price', bi.price) ORDER BY m.title)
                              FROM billing_statement_items bi JOIN instructional_materials m ON m.id = bi.material_id
                             WHERE bi.billing_id = b.id) AS items
                    FROM billing_statements b
                    JOIN students s ON s.id = b.student_id
                    LEFT JOIN college_departments d ON d.id = s.department_id
                    LEFT JOIN college_programs p ON p.id = s.program_id
                    LEFT JOIN administrators a ON a.id = b.confirmed_by
                    WHERE $where
                    ORDER BY b.academic_year DESC, $termOrder DESC, paid_at DESC, b.id DESC
                    LIMIT " . (ARCHIVE_LIMIT + 1));
$st->execute($params);
$rows = $st->fetchAll();
$truncated = count($rows) > ARCHIVE_LIMIT;
if ($truncated) array_pop($rows);

$terms = [];      // per academic year + term totals, in the same newest-first order
$total = 0.0; $items = 0;
foreach ($rows as &$r) {
    $r['items'] = json_decode($r['items'] ?? '[]', true) ?: [];
    $r['total_amount'] = (float)$r['total_amount'];
    $r['amendments'] = (int)$r['amendments'];
    $key = $r['academic_year'] . '|' . $r['semester'];
    if (!isset($terms[$key])) $terms[$key] = ['academic_year' => $r['academic_year'], 'semester' => $r['semester'], 'billings' => 0, 'materials' => 0, 'total' => 0.0];
    $terms[$key]['billings']++;
    $terms[$key]['materials'] += count($r['items']);
    $terms[$key]['total'] += $r['total_amount'];
    $total += $r['total_amount']; $items += count($r['items']);
}
unset($r);

respond(true, [
    'billings' => $rows,
    'terms' => array_values($terms),
    'summary' => ['billings' => count($rows), 'materials' => $items, 'total' => round($total, 2)],
    'truncated' => $truncated,
    'generated_at' => (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('F j, Y g:i A'),
]);
