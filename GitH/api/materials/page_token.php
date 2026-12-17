<?php
// Fresh 5-minute page link for one material, for the logged-in viewer (student or admin).
// The reader asks again shortly before the link runs out.
require_once __DIR__ . '/../config/bootstrap.php';
$isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
$user = $isAdmin ? requireAdmin() : requireStudent();
$materialId = (int)($_GET['material_id'] ?? 0);
if (!$materialId) respond(false, 'Invalid request.', 422);
respond(true, makePageLink($user, $materialId));
