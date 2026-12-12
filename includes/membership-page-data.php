<?php
// Menyiapkan paket, status, dan riwayat pembayaran untuk halaman membership.
require dirname(__DIR__) . '/database.php';
require dirname(__DIR__) . '/security.php';
require dirname(__DIR__) . '/membership_helper.php';
require dirname(__DIR__) . '/age_gate.php';
require dirname(__DIR__) . '/midtrans.php';

require __DIR__ . '/membership-handler.php';
?>
