<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
$pageTitle = 'Dashboard Pendaftar';
$stmt = $pdo->prepare('SELECT a.*, m.name AS major_name FROM applicants a LEFT JOIN majors m ON m.id = a.major_id WHERE a.user_id = ?');
$stmt->execute([current_user()['id']]);
$applicant = $stmt->fetch();
$docStmt = $pdo->prepare('SELECT COUNT(*) FROM documents WHERE applicant_id = ?');
$docStmt->execute([$applicant['id']]);
$documentCount = (int) $docStmt->fetchColumn();
$photoStmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE applicant_id = ? AND document_type = 'photo' AND mime_type IN ('image/jpeg', 'image/png')");
$photoStmt->execute([$applicant['id']]);
$photoUploaded = (int) $photoStmt->fetchColumn() > 0;
$profileComplete = $applicant['nisn'] && $applicant['address'] && $applicant['gender'] && $applicant['religion'] && $applicant['previous_school'] && $applicant['major_id'];
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Halo, <?= e(current_user()['name']) ?>!</h1><p>Berikut ringkasan proses pendaftaranmu di SMK Nusantara.</p></div>
<div class="stats-grid">
    <div class="stat"><span>Status pendaftaran</span><strong style="font-size:19px"><span class="badge badge-<?= e($applicant['status']) ?>"><?= e(status_label($applicant['status'])) ?></span></strong></div>
    <div class="stat"><span>Kelengkapan biodata</span><strong><?= $profileComplete ? 'Lengkap' : 'Belum' ?></strong></div>
    <div class="stat"><span>Berkas diunggah</span><strong><?= $documentCount ?></strong></div>
    <div class="stat"><span>Jurusan pilihan</span><strong style="font-size:17px"><?= e($applicant['major_name'] ?? 'Belum dipilih') ?></strong></div>
</div>
<div class="split section">
    <section class="card"><h2>Langkah Pendaftaran</h2>
        <p><a href="<?= e(url('student/profile.php')) ?>">1. Lengkapi biodata dan pilih jurusan</a></p>
        <p><a href="<?= e(url('student/documents.php')) ?>">2. Unggah berkas persyaratan</a></p>
        <p>3. Kirim pendaftaran untuk diverifikasi admin</p>
        <div class="note">Pendaftaran baru akan masuk ke daftar admin setelah kamu menekan tombol <b>Kirim Pendaftaran</b>.</div>
    </section>
    <section class="card"><h2>Hasil Verifikasi</h2>
        <p>Status saat ini: <span class="badge badge-<?= e($applicant['status']) ?>"><?= e(status_label($applicant['status'])) ?></span></p>
        <?php if ($applicant['admin_note']): ?><p><b>Catatan admin:</b><br><?= nl2br(e($applicant['admin_note'])) ?></p><?php else: ?><p class="muted">Belum ada catatan dari admin.</p><?php endif; ?>
        <?php if ($applicant['status'] === 'draft' || $applicant['status'] === 'rejected'): ?>
            <form method="post" action="<?= e(url('student/submit.php')) ?>" onsubmit="return confirm('Kirim pendaftaran sekarang? Pastikan biodata dan berkas sudah benar.');">
                <?= csrf_field() ?>
                <button class="btn btn-primary" type="submit" <?= (!$profileComplete || !$photoUploaded) ? 'disabled title="Lengkapi biodata dan unggah pas foto 3 x 4 terlebih dahulu"' : '' ?>>Kirim Pendaftaran</button>
            </form>
            <?php if (!$profileComplete || !$photoUploaded): ?><p class="help">Tombol aktif setelah biodata dan jurusan lengkap serta pas foto 3 × 4 berhasil diunggah.</p><?php endif; ?>
        <?php elseif ($applicant['status'] === 'submitted'): ?>
            <p class="muted">Pendaftaranmu sedang menunggu pemeriksaan admin.</p>
        <?php else: ?>
            <div class="alert alert-success">Selamat! Pendaftaranmu telah diverifikasi.</div>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
