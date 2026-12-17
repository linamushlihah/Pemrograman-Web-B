<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('File tidak ditemukan.');
}
$stmt = $pdo->prepare('SELECT d.*, a.user_id FROM documents d JOIN applicants a ON a.id = d.applicant_id WHERE d.id = ?');
$stmt->execute([$id]);
$doc = $stmt->fetch();
if (!$doc || (current_user()['role'] !== 'admin' && (int) $doc['user_id'] !== (int) current_user()['id'])) {
    http_response_code(403);
    exit('Akses file ditolak.');
}
$storageDir = $doc['document_type'] === 'photo'
    ? __DIR__ . '/images'
    : __DIR__ . '/storage/uploads';
$path = $storageDir . '/' . basename($doc['stored_name']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File tidak tersedia di server.');
}
header('Content-Type: ' . $doc['mime_type']);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . rawurlencode(basename($doc['original_name'])) . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
