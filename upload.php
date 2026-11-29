<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request.'], 405);
}

// PHP drops the whole request when it is bigger than post_max_size
if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    jsonResponse(['success' => false, 'field' => 'photo',
        'message' => 'The selected photos are too large to upload at once.'], 413);
}

/* ---- 1. Validate input ---- */
$name = normalizeVisitorName((string) ($_POST['visitor_name'] ?? ''));
if ($nameError = validateVisitorName($name)) {
    jsonResponse(['success' => false, 'field' => 'name', 'message' => $nameError], 422);
}

if (($_POST['consent'] ?? '') !== '1') {
    jsonResponse(['success' => false, 'field' => 'consent',
        'message' => 'Please confirm that your photos may be displayed publicly.'], 422);
}

$files = isset($_FILES['photos']) ? normalizeFilesArray($_FILES['photos']) : [];
if (!$files || (count($files) === 1 && $files[0]['error'] === UPLOAD_ERR_NO_FILE)) {
    jsonResponse(['success' => false, 'field' => 'photo', 'message' => 'Please choose at least one photo.'], 422);
}
if (count($files) > MAX_FILES_PER_UPLOAD) {
    jsonResponse(['success' => false, 'field' => 'photo',
        'message' => 'You can upload up to ' . MAX_FILES_PER_UPLOAD . ' photos at once.'], 422);
}

// Check every file; keep the valid ones and report the rest
$valid = [];
$errors = [];
foreach ($files as $file) {
    $result = checkUploadedFile($file);
    if (isset($result['error'])) {
        $errors[] = $result['error'];
    } else {
        $valid[] = ['file' => $file, 'ext' => $result['ext']];
    }
}
if (!$valid) {
    jsonResponse(['success' => false, 'field' => 'photo',
        'message' => 'None of the photos could be uploaded.', 'errors' => $errors], 422);
}

/* ---- 2. Save files and database records together ---- */
$savedPaths = [];   // files written to disk, removed again if anything fails
$newPhotos = [];

try {
    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) {
        throw new RuntimeException('Cannot create uploads directory.');
    }

    $pdo = getPDO();
    $pdo->beginTransaction();

    $visitorId = findOrCreateVisitor($pdo, $name);
    $insert = $pdo->prepare(
        'INSERT INTO photos (visitor_id, filename, file_path, file_size, mime_type)
         VALUES (:visitor_id, :filename, :file_path, :file_size, :mime_type)'
    );

    foreach ($valid as $item) {
        $file = $item['file'];
        $savedName = saveUploadedFile($file, $item['ext']);
        if ($savedName === null) {
            $errors[] = '"' . cleanOriginalName((string) $file['name']) . '" could not be saved.';
            continue;
        }
        $savedPaths[] = UPLOAD_DIR . $savedName;

        $insert->execute([
            ':visitor_id' => $visitorId,
            ':filename'   => cleanOriginalName((string) $file['name']),
            ':file_path'  => UPLOAD_URL . $savedName,
            ':file_size'  => (int) $file['size'],
            ':mime_type'  => ALLOWED_EXTENSIONS[strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION))],
        ]);
        $newPhotos[] = ['id' => (int) $pdo->lastInsertId(), 'url' => UPLOAD_URL . $savedName];
    }

    if (!$newPhotos) {
        throw new RuntimeException('No file could be saved.');
    }

    $displayName = (string) $pdo->query('SELECT visitor_name FROM visitors WHERE visitor_id = ' . $visitorId)->fetchColumn();
    $pdo->commit();
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($savedPaths as $path) {       // no orphan files without a database record
        @unlink($path);
    }
    error_log('Upload failed: ' . $e->getMessage());
    jsonResponse(['success' => false,
        'message' => 'Sorry, something went wrong on the server. Please try again.'], 500);
}

/* ---- 3. Respond ---- */
foreach ($newPhotos as &$photo) {
    $photo['name'] = $displayName;
}
unset($photo);

$count = count($newPhotos);
jsonResponse([
    'success' => true,
    'message' => "Thanks, $displayName! $count photo" . ($count > 1 ? 's' : '') . ' added to the slideshow.',
    'photos'  => $newPhotos,
    'errors'  => $errors,
]);
