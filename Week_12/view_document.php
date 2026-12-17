<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Gambar tidak ditemukan.');
}

$stmt = $pdo->prepare(
    'SELECT d.*, a.user_id
     FROM documents d
     JOIN applicants a ON a.id = d.applicant_id
     WHERE d.id = ?'
);
$stmt->execute([$id]);
$document = $stmt->fetch();

if (!$document || (current_user()['role'] !== 'admin'
    && (int) $document['user_id'] !== (int) current_user()['id'])) {
    http_response_code(403);
    exit('Akses gambar ditolak.');
}

// Endpoint ini hanya untuk menampilkan gambar, bukan PDF atau jenis file lain.
if (!in_array($document['mime_type'], ['image/jpeg', 'image/png'], true)) {
    http_response_code(415);
    exit('Dokumen ini bukan gambar yang dapat ditampilkan.');
}

$storedName = basename($document['stored_name']);
$storageDir = $document['document_type'] === 'photo'
    ? __DIR__ . '/images'
    : __DIR__ . '/storage/uploads';
$path = $storageDir . '/' . $storedName;
if (!is_file($path)) {
    http_response_code(404);
    exit('Gambar tidak tersedia di server.');
}

$extension = $document['mime_type'] === 'image/png' ? 'png' : 'jpg';
header('Content-Type: ' . $document['mime_type']);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="document-preview.' . $extension . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, max-age=0');
readfile($path);
exit;
