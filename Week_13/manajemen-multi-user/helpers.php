<?php
/** Fungsi bantuan umum. File ini tidak boleh diakses sebagai halaman mandiri. */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function role_label(string $role): string
{
    $labels = [
        'admin' => 'Administrator',
        'pegawai' => 'Pegawai',
        'pengurus' => 'Pengurus',
    ];
    return $labels[$role] ?? 'Pengguna';
}

function dashboard_for_role(string $role): ?string
{
    $pages = [
        'admin' => 'halaman_admin.php',
        'pegawai' => 'halaman_pegawai.php',
        'pengurus' => 'halaman_pengurus.php',
    ];
    return $pages[$role] ?? null;
}
