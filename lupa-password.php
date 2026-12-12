<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'lupa-password';
$_SESSION['tf_params'] = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/index.php';
    exit;
}
header('Location: ./', true, 302);
exit;
