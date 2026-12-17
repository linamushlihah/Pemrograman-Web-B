<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Jalankan file ini melalui terminal/Command Prompt, bukan browser.\n");
}
$email = 'admin@smknusantara.sch.id';
$password = 'Admin123!';
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "Akun admin sudah tersedia: {$email}\n";
    exit;
}
$insert = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
$insert->execute(['Administrator SMK Nusantara', $email, password_hash($password, PASSWORD_DEFAULT)]);
echo "Admin berhasil dibuat.\nEmail: {$email}\nPassword: {$password}\nSegera ganti password setelah login.\n";
