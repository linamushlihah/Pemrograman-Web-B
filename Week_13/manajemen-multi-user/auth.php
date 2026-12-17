<?php
require_once __DIR__ . '/helpers.php';

function require_role(string $requiredRole): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        header('Location: index.php?pesan=login_dulu');
        exit;
    }

    if ($_SESSION['role'] !== $requiredRole) {
        $destination = dashboard_for_role((string) $_SESSION['role']);
        if ($destination !== null) {
            header('Location: ' . $destination . '?pesan=akses_ditolak');
            exit;
        }
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?pesan=role_tidak_valid');
        exit;
    }
}

function require_any_login(): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        header('Location: index.php?pesan=login_dulu');
        exit;
    }
}
