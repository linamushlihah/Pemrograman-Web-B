<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php');
$pageTitle = 'Login';
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
        set_flash('success', 'Login berhasil. Selamat datang!');
        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php');
    }
    $error = 'Email atau kata sandi salah.';
}
require __DIR__ . '/includes/header.php';
?>
<div class="card form-card">
    <div class="page-head"><h1 class="page-title">Login PPDB</h1><p>Masuk untuk mengelola pendaftaran atau memeriksa data calon siswa.</p></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($email) ?>" required></div>
        <div class="form-group"><label for="password">Kata sandi</label><input id="password" type="password" name="password" required></div>
        <button class="btn btn-primary" type="submit">Masuk</button>
    </form>
    <p class="muted">Belum punya akun? <a href="<?= e(url('register.php')) ?>">Buat akun baru</a>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
