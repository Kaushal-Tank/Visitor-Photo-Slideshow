<?php
declare(strict_types=1);

/* ---------- Database ---------- */

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}

/* ---------- Responses ---------- */

function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/* ---------- Visitors ---------- */

// Trim, collapse repeated spaces and use consistent capitalisation ("maya   PATEL" -> "Maya Patel").
function normalizeVisitorName(string $name): string
{
    $name = preg_replace('/\s+/u', ' ', trim($name)) ?? '';
    return mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
}

// Returns an error message, or null when the (normalized) name is valid.
function validateVisitorName(string $name): ?string
{
    if (!mb_check_encoding($name, 'UTF-8')) {
        return 'Please enter a valid name.';
    }
    $length = mb_strlen($name);
    if ($length < 2 || $length > 100) {
        return 'Your name must be between 2 and 100 characters.';
    }
    if (!preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'’-]*$/u', $name)) {
        return 'Your name can only contain letters, spaces, apostrophes, hyphens and dots.';
    }
    return null;
}

// Returns the visitor's ID, creating the visitor if the name is new.
// The unique, case-insensitive index on visitor_name makes this safe even when
// two people submit the same new name at the same moment.
function findOrCreateVisitor(PDO $pdo, string $name): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO visitors (visitor_name) VALUES (:name)
         ON DUPLICATE KEY UPDATE visitor_id = LAST_INSERT_ID(visitor_id)'
    );
    $stmt->execute([':name' => $name]);
    return (int) $pdo->lastInsertId();
}

/* ---------- Uploaded files ---------- */

// Turns PHP's $_FILES['photos'] structure into a simple list of single files.
function normalizeFilesArray(array $files): array
{
    if (!is_array($files['name'])) {
        return [$files];
    }
    $list = [];
    foreach (array_keys($files['name']) as $i) {
        $list[] = [
            'name'     => $files['name'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ];
    }
    return $list;
}

function cleanOriginalName(string $name): string
{
    $name = basename(str_replace('\\', '/', $name));
    $name = preg_replace('/[\x00-\x1F\x7F]/u', '', $name) ?? '';
    return mb_substr($name, 0, 200) ?: 'photo';
}

function uploadErrorMessage(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'file is larger than the server allows',
        UPLOAD_ERR_PARTIAL                        => 'file was only partly uploaded',
        UPLOAD_ERR_NO_FILE                        => 'no file was uploaded',
        default                                   => 'server error while receiving the file',
    };
}

// Checks one uploaded file. Returns ['error' => ...] or ['mime' => ..., 'ext' => ...].
function checkUploadedFile(array $file): array
{
    $label = '"' . cleanOriginalName((string) ($file['name'] ?? 'photo')) . '"';

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['error' => "$label could not be uploaded: " . uploadErrorMessage((int) $file['error']) . '.'];
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return ['error' => "$label was rejected."];
    }
    if ($file['size'] <= 0 || $file['size'] > MAX_FILE_SIZE) {
        return ['error' => "$label must be smaller than 5 MB."];
    }

    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!isset(ALLOWED_EXTENSIONS[$extension])) {
        return ['error' => "$label is not a JPG, PNG or WEBP image."];
    }

    // Check the real file content, not what the browser claims
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($mime !== ALLOWED_EXTENSIONS[$extension]) {
        return ['error' => "$label is not a valid " . strtoupper($extension) . ' image.'];
    }
    if (@getimagesize($file['tmp_name']) === false) {
        return ['error' => "$label is not a valid image."];
    }

    return ['mime' => $mime, 'ext' => STORED_EXTENSION[$mime]];
}

// Moves the file into uploads/ under a random unique name. Returns the saved name or null.
function saveUploadedFile(array $file, string $extension): ?string
{
    $savedName = date('Ymd') . '_' . bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $savedName)) {
        return null;
    }
    chmod(UPLOAD_DIR . $savedName, 0644);
    return $savedName;
}
