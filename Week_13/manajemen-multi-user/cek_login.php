<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    $_SESSION['login_error'] = 'Permintaan tidak valid. Silakan coba login kembali.';
    header('Location: index.php');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '' || strlen($username) > 50) {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: index.php');
    exit;
}

try {
    $stmt = $koneksi->prepare('SELECT id, nama, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $_SESSION['login_error'] = 'Username atau password salah.';
        header('Location: index.php');
        exit;
    }

    $destination = dashboard_for_role((string) $user['role']);
    if ($destination === null) {
        $_SESSION['login_error'] = 'Role akun tidak valid. Hubungi administrator.';
        header('Location: index.php');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login_at'] = time();
    unset($_SESSION['csrf_token'], $_SESSION['login_error']);

    header('Location: ' . $destination);
    exit;
} catch (mysqli_sql_exception $e) {
    error_log('Login query error: ' . $e->getMessage());
    $_SESSION['login_error'] = 'Terjadi kesalahan saat memeriksa akun. Pastikan database sudah diimpor.';
    header('Location: index.php');
    exit;
}
