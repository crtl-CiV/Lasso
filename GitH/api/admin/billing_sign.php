<?php
// Admin marks a printed billing statement as signed (the paper is signed before the student pays
// at the cashier). From then on only an admin can cancel or change it. "unsign" undoes a mistaken click.
require_once __DIR__ . '/../config/bootstrap.php';
$admin = requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Invalid request method.', 405);
$in = jsonInput();
$code = trim($in['billing_code'] ?? '');
$action = $in['action'] ?? 'sign';
if (!in_array($action, ['sign', 'unsign'], true)) respond(false, 'Invalid action.', 422);

$db = getDB();
$st = $db->prepare("SELECT id, status, signed_at FROM billing_statements WHERE billing_code = ?");
$st->execute([$code]);
$b = $st->fetch();
if (!$b) respond(false, 'Billing statement not found.', 404);
if ($b['status'] === 'paid') respond(false, 'This billing was already approved.', 409);

if ($action === 'sign') {
    if ($b['signed_at']) respond(false, 'This billing is already marked as signed.', 409);
    $db->prepare("UPDATE billing_statements SET signed_by = ?, signed_at = NOW() WHERE id = ?")->execute([$admin['id'], $b['id']]);
    respond(true, ['message' => "Billing $code marked as signed. The student can no longer cancel it."]);
}
if (!$b['signed_at']) respond(false, 'This billing is not marked as signed.', 409);
$db->prepare("UPDATE billing_statements SET signed_by = NULL, signed_at = NULL WHERE id = ?")->execute([$b['id']]);
respond(true, ['message' => "Signed mark removed from $code."]);
