<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('student/documents.php');
}
verify_csrf();

$type = $_POST['document_type'] ?? '';
$allowedTypes = ['photo', 'family_card', 'birth_certificate', 'diploma'];
if (!is_string($type) || !in_array($type, $allowedTypes, true)) {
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
if (!is_array($file) || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'Ukuran file melebihi batas upload_max_filesize pada php.ini.',
        UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas yang diizinkan formulir.',
        UPLOAD_ERR_PARTIAL => 'File hanya terunggah sebagian. Coba unggah ulang.',
        UPLOAD_ERR_NO_FILE => 'Pilih file yang akan diunggah.',
        UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia di server.',
        UPLOAD_ERR_CANT_WRITE => 'Server gagal menulis file yang diunggah.',
        UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh konfigurasi ekstensi PHP.',
    ];
    $errorCode = is_array($file) ? (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) : UPLOAD_ERR_NO_FILE;
    set_flash('danger', $uploadErrors[$errorCode] ?? 'Upload gagal. Periksa file dan coba kembali.');
    redirect('student/documents.php');
}

$maxSize = 2 * 1024 * 1024; // 2 MB
if ((int) $file['size'] <= 0 || (int) $file['size'] > $maxSize) {
    set_flash('danger', 'Ukuran file harus lebih dari 0 dan maksimal 2 MB.');
    redirect('student/documents.php');
}

if (!is_uploaded_file($file['tmp_name'])) {
    set_flash('danger', 'File upload tidak valid. Silakan pilih file dari perangkatmu.');
    redirect('student/documents.php');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

// Pas foto hanya boleh berupa gambar. Dokumen lain boleh PDF/JPG/PNG.
if ($type === 'photo') {
    $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
} else {
    $allowedMimes = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];
}

if (!is_string($mime) || !isset($allowedMimes[$mime])) {
    $message = $type === 'photo'
        ? 'Pas foto harus berformat JPG/JPEG atau PNG.'
        : 'Format dokumen harus PDF, JPG/JPEG, atau PNG.';
    set_flash('danger', $message);
    redirect('student/documents.php');
}

// Pastikan file ber-MIME gambar memang dapat dibaca sebagai gambar.
if (str_starts_with($mime, 'image/')) {
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        set_flash('danger', 'File gambar tidak valid atau rusak.');
        redirect('student/documents.php');
    }
    if ($type === 'photo') {
        $width = (int) $imageInfo[0];
        $height = (int) $imageInfo[1];
        $ratio = $height > 0 ? $width / $height : 0;
        // Rasio pas foto 3:4 (lebar:tinggi), dengan toleransi kecil untuk pembulatan crop.
        if ($height <= $width || abs($ratio - 0.75) > 0.03) {
            set_flash('danger', 'Pas foto harus berorientasi potret dengan rasio 3:4 (lebar:tinggi).');
            redirect('student/documents.php');
        }
    }
}

$storedName = bin2hex(random_bytes(20)) . '.' . $allowedMimes[$mime];
// Pas foto ditempatkan di folder images/ sesuai latihan; dokumen lain tetap di storage/uploads/.
$uploadDir = $type === 'photo'
    ? __DIR__ . '/../images'
    : __DIR__ . '/../storage/uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0750, true) && !is_dir($uploadDir)) {
    set_flash('danger', 'Folder penyimpanan upload tidak dapat dibuat.');
    redirect('student/documents.php');
}
if (!is_writable($uploadDir)) {
    set_flash('danger', 'Folder penyimpanan upload tidak memiliki izin tulis.');
    redirect('student/documents.php');
}

$destination = $uploadDir . '/' . $storedName;
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    set_flash('danger', 'File tidak dapat disimpan di server.');
    redirect('student/documents.php');
}

$existingStmt = $pdo->prepare('SELECT stored_name FROM documents WHERE applicant_id = ? AND document_type = ?');
$existingStmt->execute([$applicant['id'], $type]);
$existing = $existingStmt->fetch();

try {
    $pdo->beginTransaction();
    $upsert = $pdo->prepare(
        'INSERT INTO documents (applicant_id, document_type, original_name, stored_name, mime_type)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            original_name = VALUES(original_name),
            stored_name = VALUES(stored_name),
            mime_type = VALUES(mime_type),
            uploaded_at = CURRENT_TIMESTAMP'
    );
    $upsert->execute([
        $applicant['id'],
        $type,
        basename((string) $file['name']),
        $storedName,
        $mime,
    ]);
    $pdo->commit();

    // Hapus file versi lama hanya setelah data baru berhasil disimpan.
    if ($existing && !empty($existing['stored_name'])) {
        $oldPath = $uploadDir . '/' . basename($existing['stored_name']);
        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }

    set_flash('success', $type === 'photo' ? 'Pas foto berhasil diunggah.' : 'Berkas berhasil diunggah.');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if (is_file($destination)) {
        unlink($destination);
    }
    set_flash('danger', 'Data berkas gagal disimpan. Silakan coba kembali.');
}

redirect('student/documents.php');
