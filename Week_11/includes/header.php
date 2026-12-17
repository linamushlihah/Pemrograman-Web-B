<?php
$user = current_user();
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="<?= e(url('index.php')) ?>"><span class="brand-mark">N</span><span>SMK <b>NUSANTARA</b><small>PPDB ONLINE</small></span></a>
        <nav class="nav-links">
            <a href="<?= e(url('index.php')) ?>">Beranda</a>
            <?php if ($user && $user['role'] === 'student'): ?>
                <a href="<?= e(url('student/dashboard.php')) ?>">Dashboard</a>
                <a href="<?= e(url('student/profile.php')) ?>">Biodata</a>
                <a href="<?= e(url('student/documents.php')) ?>">Berkas</a>
            <?php elseif ($user && $user['role'] === 'admin'): ?>
                <a href="<?= e(url('admin/dashboard.php')) ?>">Dashboard Admin</a>
                <a href="<?= e(url('admin/applicants.php')) ?>">Data Pendaftar</a>
                <a href="<?= e(url('admin/majors.php')) ?>">Jurusan</a>
                <a href="<?= e(url('admin/reports.php')) ?>">Laporan</a>
            <?php endif; ?>
            <?php if ($user): ?>
                <a href="<?= e(url('change_password.php')) ?>">Ganti Kata Sandi</a>
                <span class="nav-user"><?= e($user['name']) ?></span>
                <form class="nav-logout" method="post" action="<?= e(url('logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline btn-small" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Masuk</a>
                <a class="btn btn-primary btn-small" href="<?= e(url('register.php')) ?>">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
