<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Data pendaftar tidak ditemukan.'); }
$pageTitle = 'Detail Pendaftar';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $newStatus = $_POST['status'] ?? '';
    $note = trim($_POST['admin_note'] ?? '');
    if (!in_array($newStatus, ['submitted', 'verified', 'rejected'], true)) {
        set_flash('danger', 'Status tidak valid.');
    } else {
        $update = $pdo->prepare('UPDATE applicants SET status = ?, admin_note = ? WHERE id = ?');
        $update->execute([$newStatus, $note ?: null, $id]);
        set_flash('success', 'Status pendaftaran berhasil diperbarui.');
    }
    redirect('admin/applicant.php?id=' . $id);
}
$stmt = $pdo->prepare('SELECT a.*, u.name, u.email, m.name AS major_name FROM applicants a JOIN users u ON u.id = a.user_id LEFT JOIN majors m ON m.id = a.major_id WHERE a.id = ?');
$stmt->execute([$id]);
$applicant = $stmt->fetch();
if (!$applicant) { http_response_code(404); exit('Data pendaftar tidak ditemukan.'); }
$docStmt = $pdo->prepare('SELECT * FROM documents WHERE applicant_id = ? ORDER BY document_type');
$docStmt->execute([$id]);
$documents = $docStmt->fetchAll();
$docLabels = ['photo' => 'Pas foto', 'family_card' => 'Kartu Keluarga', 'birth_certificate' => 'Akta Kelahiran', 'diploma' => 'Ijazah / SKL'];
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Detail Calon Siswa</h1><p>Periksa biodata, berkas, dan hasil verifikasi.</p></div>
<div class="split">
    <section class="card"><h2>Informasi Pendaftar</h2><div class="info-list">
        <div>Nama</div><div><b><?= e($applicant['name']) ?></b></div>
        <div>Email</div><div><?= e($applicant['email']) ?></div>
        <div>NISN</div><div><?= e($applicant['nisn'] ?? '-') ?></div>
        <div>Jenis kelamin</div><div><?= e($applicant['gender'] ?? '-') ?></div>
        <div>Agama</div><div><?= e($applicant['religion'] ?? '-') ?></div>
        <div>Sekolah asal</div><div><?= e($applicant['previous_school'] ?? '-') ?></div>
        <div>Alamat</div><div><?= nl2br(e($applicant['address'] ?? '-')) ?></div>
        <div>Jurusan</div><div><?= e($applicant['major_name'] ?? '-') ?></div>
        <div>Status</div><div><span class="badge badge-<?= e($applicant['status']) ?>"><?= e(status_label($applicant['status'])) ?></span></div>
        <div>Dikirim pada</div><div><?= e($applicant['submitted_at'] ? date('d-m-Y H:i', strtotime($applicant['submitted_at'])) : '-') ?></div>
    </div></section>
    <section class="card"><h2>Verifikasi</h2>
        <form method="post">
            <?= csrf_field() ?>
            <div class="form-group"><label for="status">Status pendaftaran</label><select id="status" name="status"><option value="submitted" <?= $applicant['status'] === 'submitted' ? 'selected' : '' ?>>Menunggu verifikasi</option><option value="verified" <?= $applicant['status'] === 'verified' ? 'selected' : '' ?>>Terverifikasi</option><option value="rejected" <?= $applicant['status'] === 'rejected' ? 'selected' : '' ?>>Perlu diperbaiki</option></select></div>
            <div class="form-group"><label for="admin_note">Catatan untuk siswa</label><textarea id="admin_note" name="admin_note" placeholder="Contoh: Mohon unggah ulang berkas yang lebih jelas."><?= e($applicant['admin_note'] ?? '') ?></textarea></div>
            <button class="btn btn-primary" type="submit">Simpan Verifikasi</button>
        </form>
    </section>
</div>
<section class="card section"><h2>Berkas Persyaratan</h2>
    <?php if (!$documents): ?><div class="empty">Belum ada berkas yang diunggah.</div><?php else: ?>
        <?php foreach ($documents as $doc): ?>
            <div class="file-row">
                <div style="flex:1">
                    <b><?= e($docLabels[$doc['document_type']] ?? $doc['document_type']) ?></b>
                    <div class="help"><?= e($doc['original_name']) ?></div>
                    <?php if ($doc['document_type'] === 'photo' && in_array($doc['mime_type'], ['image/jpeg', 'image/png'], true)): ?>
                        <img class="photo-preview admin-photo-preview" src="<?= e(url('view_document.php?id=' . (int) $doc['id'])) ?>" alt="Pas foto <?= e($applicant['name']) ?>">
                    <?php endif; ?>
                </div>
                <a class="btn btn-outline btn-small" href="<?= e(url('download.php?id=' . (int) $doc['id'])) ?>">Unduh berkas</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<section class="card">
    <h3>Hapus Data Pendaftar</h3>
    <p class="muted">Tindakan ini akan menghapus akun siswa, data biodata, dan berkas yang diunggah secara permanen.</p>
    <form method="post" action="<?= e(url('admin/delete_applicant.php')) ?>" onsubmit="return confirm('Yakin ingin menghapus akun dan seluruh data pendaftar ini? Tindakan tidak dapat dibatalkan.');">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $applicant['id'] ?>">
        <button class="btn btn-danger" type="submit">Hapus Data Pendaftar</button>
    </form>
</section>
<p><a href="<?= e(url('admin/applicants.php')) ?>">← Kembali ke daftar pendaftar</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
