<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Data Pendaftar';
$status = $_GET['status'] ?? '';
$allowed = ['', 'draft', 'submitted', 'verified', 'rejected'];
if (!in_array($status, $allowed, true)) $status = '';
$search = trim($_GET['q'] ?? '');
$sql = 'SELECT a.id, a.nisn, a.status, a.submitted_at, u.name, u.email, m.name AS major_name FROM applicants a JOIN users u ON u.id = a.user_id LEFT JOIN majors m ON m.id = a.major_id WHERE 1=1';
$params = [];
if ($status !== '') { $sql .= ' AND a.status = ?'; $params[] = $status; }
if ($search !== '') { $sql .= ' AND (u.name LIKE ? OR u.email LIKE ? OR a.nisn LIKE ?)'; $term = '%' . $search . '%'; array_push($params, $term, $term, $term); }
$sql .= ' ORDER BY a.updated_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applicants = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Data Calon Siswa</h1><p>Lihat, cari, dan periksa data pendaftar.</p></div>
<section class="card">
    <form class="filter-row" method="get">
        <div class="form-group"><label for="q">Cari nama, email, atau NISN</label><input id="q" name="q" value="<?= e($search) ?>" placeholder="Ketik kata kunci"></div>
        <div class="form-group"><label for="status">Filter status</label><select id="status" name="status"><option value="">Semua status</option><?php foreach (['draft','submitted','verified','rejected'] as $item): ?><option value="<?= e($item) ?>" <?= $status === $item ? 'selected' : '' ?>><?= e(status_label($item)) ?></option><?php endforeach; ?></select></div>
        <button class="btn btn-primary" type="submit">Terapkan</button>
        <a class="btn btn-outline" href="<?= e(url('admin/applicants.php')) ?>">Reset</a>
    </form>
    <?php if (!$applicants): ?><div class="empty">Tidak ada data yang sesuai.</div><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>No.</th><th>Nama</th><th>NISN</th><th>Email</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($applicants as $index => $applicant): ?><tr><td><?= $index + 1 ?></td><td><?= e($applicant['name']) ?></td><td><?= e($applicant['nisn'] ?? '-') ?></td><td><?= e($applicant['email']) ?></td><td><?= e($applicant['major_name'] ?? '-') ?></td><td><span class="badge badge-<?= e($applicant['status']) ?>"><?= e(status_label($applicant['status'])) ?></span></td><td><a href="<?= e(url('admin/applicant.php?id=' . (int) $applicant['id'])) ?>">Detail / Verifikasi</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
