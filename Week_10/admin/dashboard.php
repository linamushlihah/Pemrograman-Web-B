<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Dashboard Admin';
$counts = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'submitted') AS waiting, SUM(status = 'verified') AS verified, SUM(status = 'rejected') AS rejected FROM applicants")->fetch();
$latest = $pdo->query("SELECT a.id, a.status, a.submitted_at, u.name, u.email, m.name AS major_name FROM applicants a JOIN users u ON u.id = a.user_id LEFT JOIN majors m ON m.id = a.major_id ORDER BY a.updated_at DESC LIMIT 7")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Dashboard Admin</h1><p>Kelola data calon siswa, verifikasi pendaftaran, dan laporan PPDB.</p></div>
<div class="stats-grid">
    <div class="stat"><span>Total pendaftar</span><strong><?= (int) ($counts['total'] ?? 0) ?></strong></div>
    <div class="stat"><span>Menunggu verifikasi</span><strong><?= (int) ($counts['waiting'] ?? 0) ?></strong></div>
    <div class="stat"><span>Terverifikasi</span><strong><?= (int) ($counts['verified'] ?? 0) ?></strong></div>
    <div class="stat"><span>Perlu diperbaiki</span><strong><?= (int) ($counts['rejected'] ?? 0) ?></strong></div>
</div>
<section class="card section">
    <div class="section-heading"><div><h2>Pendaftar Terbaru</h2><p>Data yang terakhir diperbarui.</p></div><a class="btn btn-primary btn-small" href="<?= e(url('admin/applicants.php')) ?>">Lihat Semua</a></div>
    <?php if (!$latest): ?><div class="empty">Belum ada pendaftar.</div><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($latest as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['major_name'] ?? '-') ?></td><td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td><td><a href="<?= e(url('admin/applicant.php?id=' . (int) $row['id'])) ?>">Detail</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
