<?php
// Memvalidasi token dan menyimpan kata sandi pengganti.

$token_mentah = trim($_GET['token'] ?? ($_POST['token'] ?? ''));
$pesan = '';
$sukses = false;
$token_valid = false;
$user_id = 0;

if ($token_mentah !== '') {
    $token_hash = hash('sha256', $token_mentah);
    $stmt = $koneksi->prepare("
        SELECT id
        FROM users
        WHERE reset_token_hash = ?
        AND reset_expires IS NOT NULL
        AND reset_expires > NOW()
        LIMIT 1
    ");
    $stmt->bind_param('s', $token_hash);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user) {
        $token_valid = true;
        $user_id = (int)$user['id'];
    } else {
        $pesan = 'Tautan reset sandi tidak valid atau sudah kedaluwarsa.';
    }
} else {
    $pesan = 'Token reset tidak ditemukan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['simpan_sandi_baru'])
    && $token_valid) {
    verifikasiCsrf();
    $sandi_baru = $_POST['sandi_baru'] ?? '';
    $sandi_baru2 = $_POST['sandi_baru2'] ?? '';

    if (strlen($sandi_baru) < 8) {
        $pesan = 'Sandi baru minimal 8 karakter.';
    } elseif ($sandi_baru !== $sandi_baru2) {
        $pesan = 'Konfirmasi sandi baru tidak cocok.';
    } else {
        $hash_baru = password_hash($sandi_baru, PASSWORD_DEFAULT);
        $upd = $koneksi->prepare("
            UPDATE users
            SET password_hash = ?, reset_token_hash = NULL, reset_expires = NULL,
                reset_attempts = 0, reset_sent_at = NULL
            WHERE id = ?
        ");
        $upd->bind_param('si', $hash_baru, $user_id);
        $upd->execute();
        $upd->close();

        $sukses = true;
        $token_valid = false;
        $pesan = 'Sandi berhasil direset. Silakan masuk menggunakan sandi baru.';
    }
}
