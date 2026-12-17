<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
$pageTitle = 'Upload Berkas';
$stmt = $pdo->prepare('SELECT id, status FROM applicants WHERE user_id = ?');
$stmt->execute([current_user()['id']]);
$applicant = $stmt->fetch();
if (!$applicant) {
    http_response_code(404);
    exit('Data biodata pendaftar tidak ditemukan.');
}
$documentsStmt = $pdo->prepare('SELECT * FROM documents WHERE applicant_id = ? ORDER BY document_type');
$documentsStmt->execute([$applicant['id']]);
$documents = [];
foreach ($documentsStmt->fetchAll() as $doc) $documents[$doc['document_type']] = $doc;
$types = [
    'photo' => 'Pas Foto 3 × 4',
    'family_card' => 'Kartu Keluarga',
    'birth_certificate' => 'Akta Kelahiran',
    'diploma' => 'Ijazah / SKL',
];
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Berkas Persyaratan</h1><p>Pas foto wajib berformat JPG/JPEG atau PNG dengan rasio 3:4. Dokumen lain dapat berupa PDF, JPG/JPEG, atau PNG. Ukuran maksimal 2 MB per berkas.</p></div>
<?php if ($applicant['status'] === 'verified'): ?><div class="alert alert-warning">Pendaftaran sudah diverifikasi. Berkas tidak dapat diubah.</div><?php endif; ?>
<div class="card">
    <h2>Upload Dokumen</h2>
    <?php foreach ($types as $type => $label): ?>
        <form class="file-row" method="post" action="<?= e(url('student/upload.php')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="document_type" value="<?= e($type) ?>">
            <div class="file-description" style="flex:1">
                <b><?= e($label) ?></b>
                <div class="help">
                    <?php if (isset($documents[$type])): ?>
                        File saat ini: <?= e($documents[$type]['original_name']) ?>
                    <?php else: ?>Belum ada file yang diunggah.<?php endif; ?>
                </div>
                <?php if ($type === 'photo' && isset($documents[$type]) && in_array($documents[$type]['mime_type'], ['image/jpeg', 'image/png'], true)): ?>
                    <img class="photo-preview" src="<?= e(url('view_document.php?id=' . (int) $documents[$type]['id'])) ?>" alt="Preview pas foto calon siswa">
                <?php endif; ?>
            </div>
            <div class="file-input-wrap" style="flex:1">
                <?php if ($type === 'photo'): ?>
                    <input type="file" name="document" accept="image/jpeg,image/png,.jpg,.jpeg,.png" required <?= $applicant['status'] === 'verified' ? 'disabled' : '' ?>>
                    <div class="help">Khusus gambar JPG/JPEG atau PNG.</div>
                <?php else: ?>
                    <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required <?= $applicant['status'] === 'verified' ? 'disabled' : '' ?>>
                <?php endif; ?>
            </div>
            <button class="btn btn-primary btn-small" type="submit" <?= $applicant['status'] === 'verified' ? 'disabled' : '' ?>>Upload</button>
        </form>
    <?php endforeach; ?>
    <p class="help">Pas foto harus berupa gambar dengan proporsi 3:4. File yang sudah ada dapat diganti dengan mengunggah file baru pada jenis dokumen yang sama.</p>
</div>
<div class="card"><h3>File yang sudah diunggah</h3>
    <?php if (!$documents): ?><div class="empty">Belum ada berkas.</div><?php else: ?>
        <?php foreach ($documents as $doc): ?>
            <div class="file-row">
                <div style="flex:1"><b><?= e($types[$doc['document_type']]) ?></b><div class="help"><?= e($doc['original_name']) ?> · <?= e(date('d-m-Y H:i', strtotime($doc['uploaded_at']))) ?></div></div>
                <?php if ($doc['document_type'] === 'photo' && in_array($doc['mime_type'], ['image/jpeg', 'image/png'], true)): ?>
                    <a class="btn btn-outline btn-small" href="<?= e(url('view_document.php?id=' . (int) $doc['id'])) ?>" target="_blank" rel="noopener">Lihat Foto</a>
                <?php endif; ?>
                <a class="btn btn-outline btn-small" href="<?= e(url('download.php?id=' . (int) $doc['id'])) ?>">Unduh</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
