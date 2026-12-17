<?php
require_once __DIR__ . '/../config/bootstrap.php';
$user = requireStudent();
$db = getDB();

$stmt = $db->prepare("SELECT b.id, b.billing_code, b.total_amount, b.semester, b.academic_year, b.status, b.created_at,
                              b.receipt_status, b.receipt_number, b.receipt_note, (b.receipt_photo IS NOT NULL) AS has_receipt, b.signed_at
                       FROM billing_statements b
                       WHERE b.student_id = ?
                       ORDER BY b.created_at DESC");
$stmt->execute([$user['id']]);
$billings = $stmt->fetchAll();

$itemStmt = $db->prepare("SELECT m.title, m.material_code, bi.price
                           FROM billing_statement_items bi
                           JOIN instructional_materials m ON m.id = bi.material_id
                           WHERE bi.billing_id = ?");
foreach ($billings as &$b) {
    $itemStmt->execute([$b['id']]);
    $b['items'] = $itemStmt->fetchAll();
    $b['amendments'] = billingAmendments($db, (int)$b['id']);
}
unset($b);

respond(true, [
    'student_name' => $user['full_name'],
    'student_id_number' => $user['student_id_number'],
    'billings' => $billings,
]);
