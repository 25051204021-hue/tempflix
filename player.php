<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'player';
if (isset($_GET['id'])) {
    $_SESSION['tf_params'] = ['id' => (int)$_GET['id'], 'episode_id' => (int)($_GET['episode_id'] ?? 0)];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/index.php';
    exit;
}
header('Location: ./', true, 302);
exit;
