<?php
// Billing page: every billing still waiting for access, with where it stands in the paper flow
// (to sign -> signed, awaiting payment -> receipt to review), plus the newest approved ones.
require_once __DIR__ . '/../config/bootstrap.php';
requireAdmin();
$db = getDB();

$rows = $db->query("SELECT b.id, b.billing_code, b.total_amount, b.semester, b.academic_year, b.created_at, b.status,
                            b.receipt_status, b.receipt_number, b.receipt_submitted_at, b.signed_at, b.print_count,
                            sa.full_name AS signed_by_name,
                            s.full_name, s.student_id_number,
                            (SELECT COUNT(*) FROM billing_statement_items bi WHERE bi.billing_id = b.id) AS item_count,
                            (SELECT COUNT(*) FROM billing_amendments ba WHERE ba.billing_id = b.id) AS amendment_count
                     FROM billing_statements b
                     JOIN students s ON s.id = b.student_id
                     LEFT JOIN administrators sa ON sa.id = b.signed_by
                     WHERE b.status = 'pending'
                     ORDER BY (b.receipt_status = 'submitted') DESC, b.receipt_submitted_at ASC NULLS LAST, b.created_at ASC")->fetchAll();
foreach ($rows as &$r) {
    $r['stage'] = $r['receipt_status'] === 'submitted' ? 'review' : ($r['signed_at'] ? 'payment' : 'sign');
    $r['item_count'] = (int)$r['item_count']; $r['amendment_count'] = (int)$r['amendment_count'];
}
unset($r);
respond(true, ['billings' => $rows]);
