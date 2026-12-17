<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/storage.php';
require_once __DIR__ . '/../config/watermark.php';
// Students read what they may see; admins can open every page of any material (drafts and trash included).
$isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
$user = $isAdmin ? requireAdmin() : requireStudent();
$db = getDB();

$materialId = (int)($_GET['material_id'] ?? 0);
$page = (int)($_GET['page'] ?? 0);
if (!$materialId || !$page) respond(false, 'Invalid request.', 422);
requirePageLink($user, $materialId, (string)($_GET['t'] ?? ''));   // 5-minute link tied to this login session

$stmt = $db->prepare("SELECT * FROM instructional_materials WHERE id = ?" . ($isAdmin ? '' : " AND status='published'"));
$stmt->execute([$materialId]);
$m = $stmt->fetch();
if (!$m) respond(false, 'Material not found.', 404);

if ($isAdmin) {
    $subscribed = true;   // full access; only the page range is checked below
} else {
    $stmt = $db->prepare("SELECT status FROM subscriptions WHERE student_id = ? AND material_id = ? AND status='active' AND expiry_date >= CURRENT_DATE");
    $stmt->execute([$user['id'], $materialId]);
    $subscribed = (bool)$stmt->fetch();
}

if (!$subscribed) {
    if (!materialOpenTo($m, eligibilityBits($db, (int)$user['id']))) {
        respond(false, 'This material is not available for your program, year level or the current term.', 403);
    }
    $nonBody = json_decode($m['non_body_pages'] ?? '[]', true) ?: [];
    $bodyPages = [];
    for ($p = 1; $p <= (int)$m['total_pages']; $p++) if (!in_array($p, $nonBody)) $bodyPages[] = $p;
    $previewAllowed = array_slice($bodyPages, 0, 5);
    if (!in_array($page, $previewAllowed, true)) {
        respond(false, 'Subscribe to this material to view this page.', 403);
    }
} elseif ($page < 1 || $page > (int)$m['total_pages']) {
    respond(false, 'Page out of range.', 404);
}

// File naming convention: {material_id}/page_{n}.jpg (in the private bucket).
// ?thumb=1 serves a small copy for the reader's page sidebar: {material_id}/thumb_{n}.jpg,
// made the first time it's asked for and kept in storage after that.
$wantThumb = !empty($_GET['thumb']);
$result = null;
if ($wantThumb) $result = downloadFromStorage(STORAGE_MATERIALS_BUCKET, $materialId . '/thumb_' . $page . '.jpg');

if (!$result) {
    foreach (['jpg', 'png', 'webp'] as $ext) {
        $result = downloadFromStorage(STORAGE_MATERIALS_BUCKET, $materialId . '/page_' . $page . '.' . $ext);
        if ($result) break;
    }
    if ($result && $wantThumb && ($small = makeThumbJpeg($result[0]))) {
        $tmp = tempnam(sys_get_temp_dir(), 'th');
        file_put_contents($tmp, $small);
        uploadToStorage(STORAGE_MATERIALS_BUCKET, $materialId . '/thumb_' . $page . '.jpg', $tmp, 'image/jpeg');   // best effort
        @unlink($tmp);
        $result = [$small, 'image/jpeg'];
    }
}

if (!$result) {
    http_response_code(404);
    header('Content-Type: text/plain');
    echo 'Page image missing.';
    exit;
}
[$fileBytes, $fileMime] = $result;

// Full pages carry the viewer's name, ID (student ID, or Admin ID for admins) and today's date as a
// near-invisible repeated watermark, so any screenshot of the page shows whose account it came from.
// (Sidebar thumbnails are too small to be worth copying, so they stay plain and shared.)
if (!$wantThumb) {
    $marked = watermarkPage($fileBytes, watermarkText($user));
    if ($marked !== null) { $fileBytes = $marked; $fileMime = 'image/jpeg'; }
    else error_log('[watermark] could not stamp material ' . $materialId . ' page ' . $page);
}

// Reading progress is recorded separately (mark_read.php), after a page has been on screen for ~2 seconds.

// Kept only in this viewer's own browser for as long as the link lives ("private": never in shared
// caches), so scrolling back doesn't download the page again. Shown inline only, never offered as a download.
header('Content-Type: ' . $fileMime);
header('Cache-Control: private, max-age=' . PAGE_LINK_TTL);
header('Vary: Cookie');
header('X-Frame-Options: SAMEORIGIN');
header('Content-Disposition: inline');
echo $fileBytes;
exit;
