<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Ganti Kata Sandi';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $currentInput = $_POST['current_password'] ?? '';
    $newInput = $_POST['new_password'] ?? '';
    $confirmInput = $_POST['confirm_password'] ?? '';
    $currentPassword = is_string($currentInput) ? $currentInput : '';
    $newPassword = is_string($newInput) ? $newInput : '';
    $confirmPassword = is_string($confirmInput) ? $confirmInput : '';

    if (strlen($newPassword) < 8 || strlen($newPassword) > 72) {
        $errors[] = 'Kata sandi baru harus terdiri dari minimal 8 dan maksimal 72 byte.';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'Konfirmasi kata sandi baru tidak sama.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([current_user()['id']]);
        $account = $stmt->fetch();

        if (!$account || !password_verify($currentPassword, $account['password_hash'])) {
            $errors[] = 'Kata sandi saat ini tidak benar.';
        } elseif (password_verify($newPassword, $account['password_hash'])) {
            $errors[] = 'Kata sandi baru harus berbeda dari kata sandi saat ini.';
        } else {
            $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $update->execute([password_hash($newPassword, PASSWORD_DEFAULT), current_user()['id']]);
            session_regenerate_id(true);
            rotate_csrf_token();
            $_SESSION['last_activity'] = time();
            set_flash('success', 'Kata sandi berhasil diperbarui. Gunakan kata sandi baru pada login berikutnya.');
            redirect_to_dashboard();
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<div class="card form-card">
    <div class="page-head"><h1 class="page-title">Ganti Kata Sandi</h1><p>Masukkan kata sandi saat ini, lalu tentukan kata sandi baru untuk akunmu.</p></div>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" action="<?= e(url('change_password.php')) ?>">
        <?= csrf_field() ?>
        <div class="form-group"><label for="current_password">Kata sandi saat ini</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required></div>
        <div class="form-group"><label for="new_password">Kata sandi baru</label><input id="new_password" type="password" name="new_password" autocomplete="new-password" minlength="8" maxlength="72" required><p class="help">Minimal 8 karakter, maksimal 72 byte.</p></div>
        <div class="form-group"><label for="confirm_password">Konfirmasi kata sandi baru</label><input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" minlength="8" maxlength="72" required></div>
        <button class="btn btn-primary" type="submit">Simpan Kata Sandi Baru</button>
        <a class="btn btn-outline" href="<?= e(url(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php')) ?>">Batal</a>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
