<?php
// Admin corrects the materials on a student's billing (e.g. a wrong item found after signing):
// removes and/or adds materials, the total is recalculated, the billing number stays the same
// (no new printout or signature), and the change is logged and emailed to the student.
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/emailer.php';
$admin = requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Invalid request method.', 405);
$in = jsonInput();
$code = trim($in['billing_code'] ?? '');
$remove = array_values(array_unique(array_map('intval', (array)($in['remove_item_ids'] ?? []))));
$add = array_values(array_unique(array_map('intval', (array)($in['add_material_ids'] ?? []))));
$note = trim((string)($in['note'] ?? ''));
if (!$remove && !$add) respond(false, 'Nothing to change: remove or add at least one material.', 422);
if (mb_strlen($note) > 500) respond(false, 'Keep the note under 500 characters.', 422);

$db = getDB();
$st = $db->prepare("SELECT b.*, s.full_name, s.university_email FROM billing_statements b JOIN students s ON s.id = b.student_id WHERE b.billing_code = ?");
$st->execute([$code]);
$b = $st->fetch();
if (!$b) respond(false, 'Billing statement not found.', 404);
if ($b['status'] === 'paid') respond(false, 'This billing was already approved, so its materials can no longer be changed.', 409);
if ($b['receipt_status'] === 'submitted') respond(false, 'A receipt for this billing is waiting for review. Reject it first, then change the materials.', 409);

$st = $db->prepare("SELECT bi.id, bi.material_id, bi.price, m.title FROM billing_statement_items bi JOIN instructional_materials m ON m.id = bi.material_id WHERE bi.billing_id = ? ORDER BY bi.id");
$st->execute([$b['id']]);
$items = $st->fetchAll();
$byId = array_column($items, null, 'id');
foreach ($remove as $id) if (!isset($byId[$id])) respond(false, 'One of the materials to remove is not on this billing. Reload and try again.', 422);
$keep = array_filter($items, fn($i) => !in_array((int)$i['id'], $remove, true));
$onBilling = array_map('intval', array_column($keep, 'material_id'));

$added = [];
if ($add) {
    $inQ = implode(',', array_fill(0, count($add), '?'));
    $st = $db->prepare("SELECT id, title, price FROM instructional_materials WHERE id IN ($inQ) AND status = 'published'");
    $st->execute($add);
    $mats = $st->fetchAll();
    if (count($mats) !== count($add)) respond(false, 'Only published materials can be added. Reload and try again.', 422);
    $sub = $db->prepare("SELECT 1 FROM subscriptions WHERE student_id = ? AND material_id = ? AND status = 'active' AND expiry_date >= CURRENT_DATE");
    foreach ($mats as $m) {
        if (in_array((int)$m['id'], $onBilling, true)) respond(false, "\"{$m['title']}\" is already on this billing.", 409);
        $sub->execute([$b['student_id'], $m['id']]);
        if ($sub->fetch()) respond(false, "The student already has active access to \"{$m['title']}\".", 409);
        $added[] = $m;
    }
}
if (!$keep && !$added) respond(false, 'A billing needs at least one material. To drop everything, cancel the billing instead.', 422);

$oldTotal = (float)$b['total_amount'];
$newTotal = array_sum(array_map(fn($i) => (float)$i['price'], $keep)) + array_sum(array_map(fn($m) => (float)$m['price'], $added));
$removedLog = array_map(fn($id) => ['title' => $byId[$id]['title'], 'price' => (float)$byId[$id]['price']], $remove);
$addedLog = array_map(fn($m) => ['title' => $m['title'], 'price' => (float)$m['price']], $added);

$db->beginTransaction();
if ($remove) {
    $inQ = implode(',', array_fill(0, count($remove), '?'));
    $db->prepare("DELETE FROM billing_statement_items WHERE billing_id = ? AND id IN ($inQ)")->execute(array_merge([$b['id']], $remove));
}
$ins = $db->prepare("INSERT INTO billing_statement_items (billing_id, material_id, price) VALUES (?, ?, ?)");
foreach ($added as $m) $ins->execute([$b['id'], $m['id'], $m['price']]);
$db->prepare("UPDATE billing_statements SET total_amount = ? WHERE id = ?")->execute([$newTotal, $b['id']]);
// a removed material goes back to nothing; an added one leaves the student's cart if it was there
if ($added) {
    $inQ = implode(',', array_fill(0, count($added), '?'));
    $db->prepare("DELETE FROM cart_items WHERE student_id = ? AND material_id IN ($inQ)")->execute(array_merge([$b['student_id']], array_column($added, 'id')));
}
$db->prepare("INSERT INTO billing_amendments (billing_id, admin_id, added, removed, old_total, new_total, note) VALUES (?, ?, ?, ?, ?, ?, ?)")
   ->execute([$b['id'], $admin['id'], json_encode($addedLog), json_encode($removedLog), $oldTotal, $newTotal, $note !== '' ? $note : null]);
$db->commit();

$mailed = emailBillingAmended($b['university_email'], $b['full_name'], $code, $addedLog, $removedLog, $oldTotal, $newTotal, $note);
respond(true, [
    'message' => sprintf('Billing %s updated. New total: ₱%s (was ₱%s).', $code, number_format($newTotal, 2), number_format($oldTotal, 2))
               . ($mailed ? ' The student was notified by email.' : ' (The email notification could not be sent.)'),
    'new_total' => $newTotal, 'old_total' => $oldTotal, 'email_sent' => $mailed,
]);
