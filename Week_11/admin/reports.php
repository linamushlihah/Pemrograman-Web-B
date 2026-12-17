<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
if (($_GET['export'] ?? '') === 'csv') {
    $rows = $pdo->query('SELECT a.id, u.name, u.email, a.nisn, a.gender, a.religion, a.previous_school, a.address, m.name AS major_name, a.status, a.submitted_at FROM applicants a JOIN users u ON u.id = a.user_id LEFT JOIN majors m ON m.id = a.major_id ORDER BY a.id DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-ppdb-smk-nusantara.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID','Nama','Email','NISN','Jenis Kelamin','Agama','Sekolah Asal','Alamat','Jurusan','Status','Tanggal Kirim']);
    foreach ($rows as $row) fputcsv($out, $row);
    fclose($out);
    exit;
}
require_role('admin');
$pageTitle = 'Laporan PPDB';
$summary = $pdo->query("SELECT status, COUNT(*) AS total FROM applicants GROUP BY status")->fetchAll();
$counts = ['draft' => 0, 'submitted' => 0, 'verified' => 0, 'rejected' => 0];
foreach ($summary as $item) $counts[$item['status']] = (int) $item['total'];
$byMajor = $pdo->query('SELECT m.name, COUNT(a.id) AS total FROM majors m LEFT JOIN applicants a ON a.major_id = m.id GROUP BY m.id ORDER BY total DESC, m.name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Laporan PPDB</h1><p>Ringkasan pendaftaran berdasarkan status dan pilihan jurusan.</p></div>
<div class="stats-grid">
    <div class="stat"><span>Belum dikirim</span><strong><?= $counts['draft'] ?></strong></div>
    <div class="stat"><span>Menunggu verifikasi</span><strong><?= $counts['submitted'] ?></strong></div>
    <div class="stat"><span>Terverifikasi</span><strong><?= $counts['verified'] ?></strong></div>
    <div class="stat"><span>Perlu diperbaiki</span><strong><?= $counts['rejected'] ?></strong></div>
</div>
<section class="card section"><div class="section-heading"><div><h2>Pendaftar per Jurusan</h2><p>Jumlah calon siswa untuk setiap program keahlian.</p></div><a class="btn btn-primary" href="<?= e(url('admin/reports.php?export=csv')) ?>">Export CSV</a></div>
    <div class="table-wrap"><table><thead><tr><th>Jurusan</th><th>Jumlah Pendaftar</th></tr></thead><tbody><?php foreach ($byMajor as $major): ?><tr><td><?= e($major['name']) ?></td><td><?= (int) $major['total'] ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
