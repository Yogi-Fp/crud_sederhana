<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

function isAdmin(): bool
{
    return ($_SESSION['role'] ?? 'user') === 'admin';
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        header('Location: index.php?error=akses');
        exit;
    }
}
?>
