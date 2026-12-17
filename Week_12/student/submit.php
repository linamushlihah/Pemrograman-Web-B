<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('student/dashboard.php');
verify_csrf();
$stmt = $pdo->prepare('SELECT * FROM applicants WHERE user_id = ?');
$stmt->execute([current_user()['id']]);
$applicant = $stmt->fetch();
$required = ['nisn', 'address', 'gender', 'religion', 'previous_school', 'major_id'];
foreach ($required as $field) {
    if (empty($applicant[$field])) {
        set_flash('warning', 'Lengkapi semua biodata dan pilihan jurusan sebelum mengirim pendaftaran.');
        redirect('student/profile.php');
    }
}
$photo = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE applicant_id = ? AND document_type = 'photo' AND mime_type IN ('image/jpeg', 'image/png')");
$photo->execute([$applicant['id']]);
if ((int) $photo->fetchColumn() < 1) {
    set_flash('warning', 'Unggah pas foto 3 × 4 berformat JPG/JPEG atau PNG sebelum mengirim pendaftaran.');
    redirect('student/documents.php');
}
if ($applicant['status'] === 'verified') {
    set_flash('warning', 'Pendaftaran yang sudah diverifikasi tidak dapat dikirim ulang.');
    redirect('student/dashboard.php');
}
$update = $pdo->prepare("UPDATE applicants SET status = 'submitted', submitted_at = NOW(), admin_note = NULL WHERE id = ?");
$update->execute([$applicant['id']]);
set_flash('success', 'Pendaftaran berhasil dikirim dan menunggu verifikasi admin.');
redirect('student/dashboard.php');
