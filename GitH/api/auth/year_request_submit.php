<?php
// Student asks to change their profile: year level, student status (Regular/Irregular), or both.
// Proof is either the ID (front + back, validated for the term) or the COR (Certificate of
// Registration). An admin approves or rejects it on the Users page.
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/storage.php';
$user = requireStudent();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Invalid request method.', 405);

$db = getDB();
$reqYear = trim($_POST['requested_year_level'] ?? '');
$reqStatus = trim($_POST['requested_status'] ?? '');
$proof = ($_POST['proof_type'] ?? 'id') === 'cor' ? 'cor' : 'id';
if ($reqYear !== '' && !in_array($reqYear, YEAR_LABELS, true)) respond(false, 'Please choose a valid year level.', 422);
if ($reqStatus !== '' && !in_array($reqStatus, STUDENT_STATUSES, true)) respond(false, 'Please choose Regular or Irregular.', 422);

$stmt = $db->prepare('SELECT year_level, student_status FROM students WHERE id = ?');
$stmt->execute([$user['id']]);
$cur = $stmt->fetch();
if ($reqYear === $cur['year_level']) $reqYear = '';          // unchanged parts are simply left out
if ($reqStatus === $cur['student_status']) $reqStatus = '';
if ($reqYear === '' && $reqStatus === '') respond(false, 'Choose a new year level or a new student status — what you picked is already your current profile.', 422);

$stmt = $db->prepare("SELECT 1 FROM year_level_requests WHERE student_id = ? AND status = 'pending'");
$stmt->execute([$user['id']]);
if ($stmt->fetch()) respond(false, 'You already have a pending profile change request. Please wait for it to be reviewed.', 409);

// ID: front + back required. COR: one photo required, a second page is optional.
$need = $proof === 'id' ? ['id_photo' => 'the front of your ID', 'id_photo_back' => 'the back of your ID'] : ['id_photo' => 'your COR'];
foreach ($need as $field => $what) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) respond(false, "Please attach a photo of $what.", 422);
}
$fields = array_keys($need);
if ($proof === 'cor' && !empty($_FILES['id_photo_back']) && $_FILES['id_photo_back']['error'] === UPLOAD_ERR_OK) $fields[] = 'id_photo_back';
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$mimes = [];
foreach ($fields as $field) {
    $mimes[$field] = mime_content_type($_FILES[$field]['tmp_name']);
    if (!isset($allowed[$mimes[$field]])) respond(false, 'Proof photos must be JPG, PNG or WEBP images.', 422);
}

// Stored in the PRIVATE bucket; only admins can view them through year_request_photo.php
$paths = ['id_photo' => null, 'id_photo_back' => null];
foreach ($fields as $field) {
    $side = $field === 'id_photo' ? ($proof === 'cor' ? 'cor' : 'front') : ($proof === 'cor' ? 'cor2' : 'back');
    $paths[$field] = 'year-proofs/' . $user['id'] . '_' . $side . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $allowed[$mimes[$field]];
    if (!uploadToStorage(STORAGE_MATERIALS_BUCKET, $paths[$field], $_FILES[$field]['tmp_name'], $mimes[$field])) {
        deleteStorageObjects(STORAGE_MATERIALS_BUCKET, array_values(array_filter($paths)));
        respond(false, 'Could not upload your proof photos. Please try again.', 500);
    }
}

$db->prepare("INSERT INTO year_level_requests (student_id, current_year_level, requested_year_level, current_status, requested_status, proof_type, id_photo, id_photo_back)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
   ->execute([$user['id'], $cur['year_level'], $reqYear ?: null, $cur['student_status'], $reqStatus ?: null, $proof, $paths['id_photo'], $paths['id_photo_back']]);

respond(true, ['message' => 'Request submitted. An administrator will review it shortly.']);
