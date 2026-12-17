<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Beranda';
$total = (int) $pdo->query("SELECT COUNT(*) FROM applicants WHERE status <> 'draft'")->fetchColumn();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <div class="eyebrow">Penerimaan Peserta Didik Baru</div>
        <h1>Mulai langkah masa depanmu bersama SMK Nusantara.</h1>
        <p>Daftar secara online, lengkapi biodata, pilih program keahlian, dan pantau proses seleksi melalui satu sistem yang mudah digunakan.</p>
        <div class="hero-actions">
            <?php if (current_user()): ?>
                <a class="btn btn-light" href="<?= e(url(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php')) ?>">Buka Dashboard</a>
            <?php else: ?>
                <a class="btn btn-light" href="<?= e(url('register.php')) ?>">Daftar Sekarang</a>
                <a class="btn btn-outline" href="<?= e(url('login.php')) ?>">Sudah Punya Akun?</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-art">
        <div class="big">🎓</div>
        <strong>PPDB Online <?= date('Y') ?>/<?= date('Y') + 1 ?></strong>
        <span>Proses pendaftaran lebih praktis, terarah, dan transparan.</span>
        <span><b><?= number_format($total) ?></b> pendaftaran telah dikirim</span>
    </div>
</section>
<section class="section">
    <div class="section-heading"><div><h2>Alur Pendaftaran</h2><p>Ikuti langkah berikut untuk menyelesaikan pendaftaran.</p></div></div>
    <div class="feature-grid">
        <article class="feature"><div class="feature-icon">👤</div><h3>1. Buat Akun</h3><p>Daftar menggunakan nama, email aktif, dan kata sandi.</p></article>
        <article class="feature"><div class="feature-icon">📝</div><h3>2. Lengkapi Data</h3><p>Isi biodata, pilih jurusan, lalu unggah berkas persyaratan.</p></article>
        <article class="feature"><div class="feature-icon">✅</div><h3>3. Pantau Seleksi</h3><p>Kirim pendaftaran dan lihat hasil verifikasi melalui dashboard.</p></article>
    </div>
</section>
<section class="section">
    <div class="section-heading"><div><h2>Program Keahlian</h2><p>Pilih jurusan sesuai minat dan rencana masa depanmu.</p></div></div>
    <div class="feature-grid">
        <?php
        $majors = $pdo->query("SELECT name, description FROM majors WHERE is_active = 1 ORDER BY name")->fetchAll();
        foreach ($majors as $major): ?>
            <article class="feature"><div class="feature-icon">📘</div><h3><?= e($major['name']) ?></h3><p><?= e($major['description'] ?? '') ?></p></article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
