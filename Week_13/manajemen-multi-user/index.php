<?php
require_once __DIR__ . '/helpers.php';

if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
    $destination = dashboard_for_role((string) $_SESSION['role']);
    if ($destination !== null) {
        header('Location: ' . $destination);
        exit;
    }
}

$messages = [
    'login_dulu' => 'Silakan login terlebih dahulu untuk melanjutkan.',
    'akses_ditolak' => 'Akses ditolak. Anda hanya dapat membuka dashboard sesuai role akun.',
    'role_tidak_valid' => 'Role akun tidak dikenali. Silakan hubungi administrator.',
    'logout' => 'Anda berhasil logout.',
    'session_expired' => 'Sesi login telah berakhir. Silakan login kembali.',
];
$message = $messages[$_GET['pesan'] ?? ''] ?? '';
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi User | Portal Pengguna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-intro">
            <div class="brand-mark">MU</div>
            <span class="eyebrow">USER ACCESS PORTAL</span>
            <h1>Multi user<br><span>user app.</span></h1>
            <p>Masuk ke ruang kerja sesuai hak akses akun Anda. Sistem akan mengarahkan setiap pengguna ke dashboard masing-masing.</p>
            <div class="role-preview">
                <div class="role-chip"><span class="role-dot dot-admin"></span>Admin</div>
                <div class="role-chip"><span class="role-dot dot-pegawai"></span>Pegawai</div>
                <div class="role-chip"><span class="role-dot dot-pengurus"></span>Pengurus</div>
            </div>
            <div class="intro-footer">Aplikasi pembelajaran PHP &amp; MySQLi</div>
        </section>

        <section class="login-panel">
            <div class="panel-heading">
                <span class="eyebrow">SELAMAT DATANG</span>
                <h2>Login akun</h2>
                <p>Masukkan username dan password yang telah terdaftar.</p>
            </div>

            <?php if ($message !== ''): ?>
                <div class="notice notice-info" role="status"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="notice notice-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form action="cek_login.php" method="POST" class="login-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <span class="input-icon">@</span>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" autocomplete="username" required maxlength="50" autofocus>
                </div>

                <div class="label-row">
                    <label for="password">Password</label>
                    <span class="field-hint">Akun terdaftar</span>
                </div>
                <div class="input-wrap">
                    <span class="input-icon">&#9679;</span>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">Lihat</button>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Masuk ke dashboard <span aria-hidden="true">&#8594;</span></button>
            </form>
            <p class="login-note">Akses dibatasi berdasarkan role akun. Jangan membagikan password Anda.</p>
        </section>
    </main>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        togglePassword.addEventListener('click', () => {
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            togglePassword.textContent = show ? 'Sembunyi' : 'Lihat';
            togglePassword.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
</body>
</html>
