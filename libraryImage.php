<?php

/*
 * libraryImage.php: serves one Coffee Library image from tblContent.
 * Any logged-in user may view it (library content is shared, not per-user).
 */
require __DIR__ . '/includes/db_connect.php';
/** @var PDO $pdo */

require __DIR__ . '/includes/auth.php';
requireLogin();

// validate the id from the query string
$contentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($contentId === false || $contentId === null || $contentId <= 0) {
    http_response_code(400);
    exit();
}

$stmt = $pdo->prepare(
    'SELECT mimeType, byteSize, imageData
     FROM tblContent
     WHERE contentId = :contentId'
);
$stmt->execute([':contentId' => $contentId]);
$image = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$image) {
    http_response_code(404);
    exit();
}

// only serve known image types
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
if (!in_array($image['mimeType'], $allowedMimes, true)) {
    http_response_code(415);
    exit();
}

header('Content-Type: ' . $image['mimeType']);
header('Content-Length: ' . (int) $image['byteSize']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');

echo $image['imageData'];
exit();
