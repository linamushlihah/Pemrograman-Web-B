<?php
require_once __DIR__ . '/auth.php';
require_role('admin');
require_once __DIR__ . '/koneksi.php';

$totalUsers = 0;
$roleCounts = ['admin' => 0, 'pegawai' => 0, 'pengurus' => 0];
$users = [];
$result = $koneksi->query('SELECT id, nama, username, role, created_at FROM users ORDER BY id ASC');
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
    $totalUsers++;
    if (isset($roleCounts[$row['role']])) {
        $roleCounts[$row['role']]++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Manajemen Multi User</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">
    <aside class="sidebar">
        <a class="sidebar-brand" href="halaman_admin.php"><span class="brand-mark small">MU</span><span>MultiUser<span class="brand-sub">CONTROL PANEL</span></span></a>
        <div class="sidebar-label">MENU UTAMA</div>
        <a class="side-link active" href="halaman_admin.php"><span>▦</span> Dashboard</a>
        <a class="side-link" href="#daftar-pengguna"><span>♙</span> Data Pengguna</a>
        <div class="sidebar-bottom"><div class="mini-profile"><div class="avatar avatar-admin">A</div><div><strong><?= e($_SESSION['nama']) ?></strong><small>Administrator</small></div></div>
            <form action="logout.php" method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="side-logout" type="submit">↪ Keluar</button></form>
        </div>
    </aside>
    <main class="dashboard-main">
        <header class="topbar"><div><span class="eyebrow">OVERVIEW</span><h1>Dashboard Admin</h1></div><div class="topbar-user"><span class="status-pill"><i></i> Sesi aktif</span><div class="avatar avatar-admin">A</div></div></header>
        <section class="welcome-card"><div><span class="welcome-kicker">ADMINISTRATOR AREA</span><h2>Halo, <?= e($_SESSION['nama']) ?> 👋</h2><p>Anda masuk sebagai Administrator. Di halaman ini Anda dapat melihat ringkasan seluruh akun yang terdaftar.</p></div><div class="welcome-art">✦</div></section>
        <section class="stats-grid">
            <article class="stat-card"><span class="stat-icon stat-blue">♙</span><span class="stat-label">Total pengguna</span><strong><?= $totalUsers ?></strong><small>Seluruh akun terdaftar</small></article>
            <article class="stat-card"><span class="stat-icon stat-purple">✦</span><span class="stat-label">Administrator</span><strong><?= $roleCounts['admin'] ?></strong><small>Role admin</small></article>
            <article class="stat-card"><span class="stat-icon stat-green">▤</span><span class="stat-label">Pegawai</span><strong><?= $roleCounts['pegawai'] ?></strong><small>Role pegawai</small></article>
            <article class="stat-card"><span class="stat-icon stat-orange">♧</span><span class="stat-label">Pengurus</span><strong><?= $roleCounts['pengurus'] ?></strong><small>Role pengurus</small></article>
        </section>
        <section class="content-card" id="daftar-pengguna"><div class="section-heading"><div><span class="eyebrow">USER DIRECTORY</span><h2>Daftar pengguna</h2><p>Informasi akun dan level akses yang terdaftar di sistem.</p></div><span class="count-badge"><?= $totalUsers ?> akun</span></div>
            <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Terdaftar</th></tr></thead><tbody>
            <?php foreach ($users as $user): ?><tr><td class="user-cell"><span class="table-avatar"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span><strong><?= e($user['nama']) ?></strong></td><td><?= e($user['username']) ?></td><td><span class="role-badge role-<?= e($user['role']) ?>"><?= e(role_label($user['role'])) ?></span></td><td><?= e(date('d M Y', strtotime($user['created_at']))) ?></td></tr><?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="4" class="empty-state">Belum ada pengguna terdaftar.</td></tr><?php endif; ?>
            </tbody></table></div>
        </section>
        <footer class="page-footer">Manajemen Multi User · PHP Native &amp; MySQLi</footer>
    </main>
</body>
</html>
