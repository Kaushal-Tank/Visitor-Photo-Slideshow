<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => 'Invalid request.'], 405);
}

try {
    // Only what the slideshow needs: photo id, image URL and the visitor's display name
    $rows = getPDO()->query(
        'SELECT p.photo_id, p.file_path, v.visitor_name
         FROM photos p
         JOIN visitors v ON v.visitor_id = p.visitor_id
         ORDER BY p.uploaded_at ASC, p.photo_id ASC'
    )->fetchAll();
} catch (Throwable $e) {
    error_log('Loading photos failed: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Could not load the photos.'], 500);
}

jsonResponse([
    'success' => true,
    'photos'  => array_map(fn(array $r) => [
        'id'   => (int) $r['photo_id'],
        'url'  => $r['file_path'],
        'name' => $r['visitor_name'],
    ], $rows),
]);
