<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    redirect_to_dashboard();
}

$pageTitle = 'Login';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $emailInput = $_POST['email'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120 || $password === '') {
        $error = 'Email atau kata sandi salah.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Perbarui hash secara otomatis bila algoritma/default cost berubah.
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $rehash = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                $rehash->execute([$newHash, $user['id']]);
            }

            // Cegah session fixation setelah autentikasi berhasil.
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            $_SESSION['last_activity'] = time();
            rotate_csrf_token();
            set_flash('success', 'Login berhasil. Selamat datang!');
            redirect_to_dashboard();
        }

        $error = 'Email atau kata sandi salah.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<div class="card form-card">
    <div class="page-head"><h1 class="page-title">Login PPDB</h1><p>Masuk untuk mengelola pendaftaran atau memeriksa data calon siswa.</p></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('login.php')) ?>">
        <?= csrf_field() ?>
        <div class="form-group"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="username" maxlength="120" required></div>
        <div class="form-group"><label for="password">Kata sandi</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
        <button class="btn btn-primary" type="submit">Masuk</button>
    </form>
    <p class="muted">Belum punya akun? <a href="<?= e(url('register.php')) ?>">Buat akun baru</a>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
