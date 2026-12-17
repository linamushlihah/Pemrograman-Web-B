<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    redirect_to_dashboard();
}

$pageTitle = 'Registrasi';
$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nameInput = $_POST['name'] ?? '';
    $emailInput = $_POST['email'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $confirmInput = $_POST['confirm_password'] ?? '';

    $name = is_string($nameInput) ? trim($nameInput) : '';
    $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';
    $confirm = is_string($confirmInput) ? $confirmInput : '';
    $nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);

    if ($nameLength < 3 || $nameLength > 100) $errors[] = 'Nama harus terdiri dari 3 sampai 100 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors[] = 'Format email tidak valid atau terlalu panjang.';
    if (strlen($password) < 8 || strlen($password) > 72) $errors[] = 'Kata sandi harus terdiri dari minimal 8 dan maksimal 72 byte.';
    if ($password !== $confirm) $errors[] = 'Konfirmasi kata sandi tidak sama.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email sudah terdaftar. Silakan login.';
        } else {
            try {
                $pdo->beginTransaction();
                // Role selalu student; pengunjung tidak bisa mendaftarkan akun admin.
                $insert = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'student')");
                $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $userId = (int) $pdo->lastInsertId();
                $applicant = $pdo->prepare('INSERT INTO applicants (user_id) VALUES (?)');
                $applicant->execute([$userId]);
                $pdo->commit();

                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $userId, 'name' => $name, 'email' => $email, 'role' => 'student'];
                $_SESSION['last_activity'] = time();
                rotate_csrf_token();
                set_flash('success', 'Akun berhasil dibuat. Silakan lengkapi biodata pendaftaran.');
                redirect('student/profile.php');
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $errors[] = 'Registrasi belum berhasil. Periksa kembali data atau coba gunakan email lain.';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<div class="card form-card">
    <div class="page-head"><h1 class="page-title">Buat Akun Pendaftar</h1><p>Isi data berikut untuk memulai proses PPDB Online.</p></div>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" action="<?= e(url('register.php')) ?>">
        <?= csrf_field() ?>
        <div class="form-group"><label for="name">Nama lengkap</label><input id="name" name="name" value="<?= e($name) ?>" autocomplete="name" required minlength="3" maxlength="100"></div>
        <div class="form-group"><label for="email">Email aktif</label><input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required maxlength="120"></div>
        <div class="form-grid">
            <div class="form-group"><label for="password">Kata sandi</label><input id="password" type="password" name="password" autocomplete="new-password" required minlength="8" maxlength="72"><p class="help">Minimal 8 karakter, maksimal 72 byte.</p></div>
            <div class="form-group"><label for="confirm_password">Ulangi kata sandi</label><input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" required minlength="8" maxlength="72"></div>
        </div>
        <button class="btn btn-primary" type="submit">Daftar Akun</button>
    </form>
    <p class="muted">Sudah memiliki akun? <a href="<?= e(url('login.php')) ?>">Login di sini</a>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
