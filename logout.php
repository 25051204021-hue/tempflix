<?php
// Mengakhiri sesi pengguna dan mengarahkan kembali ke halaman login.
require 'security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasiCsrf();
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}

header('Location: ./');
exit;
