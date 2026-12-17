<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/applicants.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('danger', 'Data pendaftar tidak valid.');
    redirect('admin/applicants.php');
}
$stmt = $pdo->prepare('SELECT a.user_id FROM applicants a WHERE a.id = ?');
$stmt->execute([$id]);
$applicant = $stmt->fetch();
if (!$applicant) {
    set_flash('warning', 'Data pendaftar sudah tidak tersedia.');
    redirect('admin/applicants.php');
}
$docs = $pdo->prepare('SELECT document_type, stored_name FROM documents WHERE applicant_id = ?');
$docs->execute([$id]);
foreach ($docs->fetchAll() as $doc) {
    $storageDir = $doc['document_type'] === 'photo'
        ? __DIR__ . '/../images'
        : __DIR__ . '/../storage/uploads';
    $path = $storageDir . '/' . basename($doc['stored_name']);
    if (is_file($path)) unlink($path);
}
$delete = $pdo->prepare('DELETE FROM users WHERE id = ?');
$delete->execute([$applicant['user_id']]); // Relasi ON DELETE CASCADE ikut menghapus applicant dan metadata dokumen.
set_flash('success', 'Data pendaftar beserta akun dan berkasnya berhasil dihapus.');
redirect('admin/applicants.php');
