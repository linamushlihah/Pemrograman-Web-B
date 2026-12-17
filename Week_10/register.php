<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    redirect(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php');
}
$pageTitle = 'Registrasi';
$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || mb_strlen($name) < 3) $errors[] = 'Nama minimal 3 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Kata sandi minimal 8 karakter.';
    if ($password !== $confirm) $errors[] = 'Konfirmasi kata sandi tidak sama.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email sudah terdaftar. Silakan login.';
        } else {
            try {
                $pdo->beginTransaction();
                $insert = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'student')");
                $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $userId = (int) $pdo->lastInsertId();
                $applicant = $pdo->prepare('INSERT INTO applicants (user_id) VALUES (?)');
                $applicant->execute([$userId]);
                $pdo->commit();
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $userId, 'name' => $name, 'email' => $email, 'role' => 'student'];
                set_flash('success', 'Akun berhasil dibuat. Silakan lengkapi biodata pendaftaran.');
                redirect('student/profile.php');
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $errors[] = 'Registrasi belum berhasil. Silakan coba kembali.';
            }
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="card form-card">
    <div class="page-head"><h1 class="page-title">Buat Akun Pendaftar</h1><p>Isi data berikut untuk memulai proses PPDB Online.</p></div>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label for="name">Nama lengkap</label><input id="name" name="name" value="<?= e($name) ?>" required maxlength="100"></div>
        <div class="form-group"><label for="email">Email aktif</label><input id="email" type="email" name="email" value="<?= e($email) ?>" required maxlength="120"></div>
        <div class="form-grid">
            <div class="form-group"><label for="password">Kata sandi</label><input id="password" type="password" name="password" required minlength="8"></div>
            <div class="form-group"><label for="confirm_password">Ulangi kata sandi</label><input id="confirm_password" type="password" name="confirm_password" required minlength="8"></div>
        </div>
        <button class="btn btn-primary" type="submit">Daftar Akun</button>
    </form>
    <p class="muted">Sudah memiliki akun? <a href="<?= e(url('login.php')) ?>">Login di sini</a>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
