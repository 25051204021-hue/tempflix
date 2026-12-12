<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'membership';
if (isset($_GET['payment'])) {
    $_SESSION['tf_flash_payment'] = trim((string)$_GET['payment']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/index.php';
    exit;
}
header('Location: ./', true, 302);
exit;
