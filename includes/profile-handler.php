<?php
// Memvalidasi dan menyimpan perubahan informasi profil pengguna.
require __DIR__ . '/profile-bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasiCsrf();
    require __DIR__ . '/profile-avatar-action.php';
    require __DIR__ . '/profile-username-action.php';
    require __DIR__ . '/profile-password-action.php';
    require __DIR__ . '/profile-security-action.php';
}
