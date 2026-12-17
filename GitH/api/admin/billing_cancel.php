<?php
// Admin cancels a billing that hasn't been approved (e.g. the student voids the whole order).
// Its materials go back to the student's cart, as when a student cancels their own.
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/storage.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Invalid request method.', 405);
$code = trim(jsonInput()['billing_code'] ?? '');
$db = getDB();
$st = $db->prepare("SELECT * FROM billing_statements WHERE billing_code = ?");
$st->execute([$code]);
$b = $st->fetch();
if (!$b) respond(false, 'Billing statement not found.', 404);
if ($b['status'] === 'paid') respond(false, 'This billing was already approved and can no longer be cancelled.', 409);

$db->beginTransaction();
$db->prepare("INSERT INTO cart_items (student_id, material_id)
              SELECT ?, material_id FROM billing_statement_items WHERE billing_id = ?
              ON CONFLICT DO NOTHING")->execute([$b['student_id'], $b['id']]);
$db->prepare("DELETE FROM billing_statements WHERE id = ?")->execute([$b['id']]);
$db->commit();
if (!empty($b['receipt_photo'])) deleteStorageObjects(STORAGE_MATERIALS_BUCKET, [$b['receipt_photo']]);
respond(true, ['message' => "Billing $code cancelled. Its materials are back in the student's cart."]);
