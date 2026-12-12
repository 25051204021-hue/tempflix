<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'dashboard';
$_SESSION['tf_params'] = isset($_GET['q']) ? ['q' => trim((string)$_GET['q'])] : [];
header('Location: ./', true, 302);
exit;
