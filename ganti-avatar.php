<?php
require __DIR__ . '/security.php';
$_SESSION['tf_view'] = 'profil';
$_SESSION['tf_params'] = ['tab' => 'avatar'];
header('Location: ./', true, 302);
exit;
