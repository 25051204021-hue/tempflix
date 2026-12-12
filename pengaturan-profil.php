<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'profil';
$_SESSION['tf_params'] = ['tab' => trim((string)($_GET['tab'] ?? ($_SESSION['tf_params']['tab'] ?? 'avatar'))) ?: 'avatar'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/index.php';
    exit;
}
header('Location: ./', true, 302);
exit;
