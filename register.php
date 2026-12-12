<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'register';
$_SESSION['tf_params'] = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/index.php';
    exit;
}
header('Location: ./', true, 302);
exit;
