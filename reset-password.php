<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'reset-password';
if (isset($_GET['token'])) {
    $_SESSION['tf_params'] = ['token' => trim((string)$_GET['token'])];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/index.php';
    exit;
}
header('Location: ./', true, 302);
exit;
