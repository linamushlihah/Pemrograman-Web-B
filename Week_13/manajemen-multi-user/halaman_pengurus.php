<?php
require_once __DIR__ . '/auth.php';
require_role('pengurus');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengurus | Manajemen Multi User</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page simple-dashboard">
    <aside class="sidebar"><a class="sidebar-brand" href="halaman_pengurus.php"><span class="brand-mark small">MU</span><span>MultiUser<span class="brand-sub">WORKSPACE</span></span></a><div class="sidebar-label">MENU UTAMA</div><a class="side-link active" href="halaman_pengurus.php"><span>▦</span> Dashboard</a><div class="sidebar-bottom"><div class="mini-profile"><div class="avatar avatar-pengurus">G</div><div><strong><?= e($_SESSION['nama']) ?></strong><small>Pengurus</small></div></div><form action="logout.php" method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="side-logout" type="submit">↪ Keluar</button></form></div></aside>
    <main class="dashboard-main"><header class="topbar"><div><span class="eyebrow">WORKSPACE</span><h1>Dashboard Pengurus</h1></div><span class="status-pill"><i></i> Sesi aktif</span></header>
        <section class="welcome-card welcome-pengurus"><div><span class="welcome-kicker">PENGURUS AREA</span><h2>Selamat datang, <?= e($_SESSION['nama']) ?> 👋</h2><p>Anda berhasil login sebagai Pengurus. Sistem menampilkan dashboard sesuai dengan role akun Anda.</p></div><div class="welcome-art">✦</div></section>
        <section class="content-card role-info-card"><span class="role-illustration purple-illustration">♧</span><div><span class="eyebrow">HAK AKSES ANDA</span><h2>Ruang kerja Pengurus</h2><p>Anda dapat mengakses dashboard pengurus. Halaman khusus Admin dan Pegawai dilindungi oleh pemeriksaan role.</p><span class="role-badge role-pengurus">Pengurus</span></div></section>
        <footer class="page-footer">Manajemen Multi User · PHP Native &amp; MySQLi</footer>
    </main>
</body>
</html>
