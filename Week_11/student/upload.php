<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('student/documents.php');
verify_csrf();
$type = $_POST['document_type'] ?? '';
$allowedTypes = ['photo', 'family_card', 'birth_certificate', 'diploma'];
if (!in_array($type, $allowedTypes, true)) {
    set_flash('danger', 'Jenis dokumen tidak valid.');
    redirect('student/documents.php');
}
$stmt = $pdo->prepare('SELECT id, status FROM applicants WHERE user_id = ?');
$stmt->execute([current_user()['id']]);
$applicant = $stmt->fetch();
if (!$applicant || $applicant['status'] === 'verified') {
    set_flash('warning', 'Berkas tidak dapat diubah pada status pendaftaran saat ini.');
    redirect('student/documents.php');
}
$file = $_FILES['document'] ?? null;
if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
    set_flash('danger', 'Upload gagal. Pilih file dan coba kembali.');
    redirect('student/documents.php');
}
if ($file['size'] > 2 * 1024 * 1024) {
    set_flash('danger', 'Ukuran file maksimal 2 MB.');
    redirect('student/documents.php');
}
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
$allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];
if (!in_array($mime, $allowedMimes, true)) {
    set_flash('danger', 'Format file harus PDF, JPG/JPEG, atau PNG.');
    redirect('student/documents.php');
}
$extension = match ($mime) {
    'application/pdf' => 'pdf',
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
};
$storedName = bin2hex(random_bytes(20)) . '.' . $extension;
$uploadDir = __DIR__ . '/../storage/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0750, true);
$destination = $uploadDir . '/' . $storedName;
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    set_flash('danger', 'File tidak dapat disimpan di server.');
    redirect('student/documents.php');
}
$existingStmt = $pdo->prepare('SELECT stored_name FROM documents WHERE applicant_id = ? AND document_type = ?');
$existingStmt->execute([$applicant['id'], $type]);
$existing = $existingStmt->fetch();
try {
    $upsert = $pdo->prepare('INSERT INTO documents (applicant_id, document_type, original_name, stored_name, mime_type) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE original_name = VALUES(original_name), stored_name = VALUES(stored_name), mime_type = VALUES(mime_type), uploaded_at = CURRENT_TIMESTAMP');
    $upsert->execute([$applicant['id'], $type, basename($file['name']), $storedName, $mime]);
    if ($existing && is_file($uploadDir . '/' . $existing['stored_name'])) unlink($uploadDir . '/' . $existing['stored_name']);
    set_flash('success', 'Berkas berhasil diunggah.');
} catch (Throwable $exception) {
    if (is_file($destination)) unlink($destination);
    set_flash('danger', 'Data berkas gagal disimpan. Silakan coba kembali.');
}
redirect('student/documents.php');
