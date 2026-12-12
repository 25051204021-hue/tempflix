<?php

// Tahap 3: Kode email diverifikasi sebelum tautan reset sekali pakai dibuat.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verifikasi_kode'])) {
    verifikasiCsrf();
    $uid = (int)($_POST['user_id'] ?? 0);
    $kode = trim($_POST['verification_code'] ?? '');

    $stmt = $koneksi->prepare("
        SELECT id, reset_token_hash, reset_expires, reset_attempts, reset_sent_at,
               reset_expires > NOW() AS code_is_valid
        FROM users
        WHERE id = ?
    ");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $verification = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $expired = !$verification
        || empty($verification['reset_token_hash'])
        || empty($verification['reset_expires'])
        || empty($verification['reset_sent_at'])
        || !(int)$verification['code_is_valid']
        || (int)$verification['reset_attempts'] >= 5;

    if ($expired) {
        $step = 1;
        $pesan = 'Kode verifikasi tidak valid atau sudah kedaluwarsa. Mulai kembali proses pemulihan.';
    } elseif (!preg_match('/^\d{6}$/', $kode)
        || !password_verify($kode, $verification['reset_token_hash'])) {
        $codeHash = $verification['reset_token_hash'];
        $upd = $koneksi->prepare("
            UPDATE users
            SET reset_attempts = LEAST(reset_attempts + 1, 5)
            WHERE id = ? AND reset_token_hash = ? AND reset_expires > NOW() AND reset_attempts < 5
        ");
        $upd->bind_param('is', $uid, $codeHash);
        $upd->execute();
        $attempted = $upd->affected_rows === 1;
        $upd->close();

        if (!$attempted) {
            $step = 1;
            $pesan = 'Kode verifikasi sudah tidak valid. Mulai kembali proses pemulihan.';
        } else {
            $stmt = $koneksi->prepare('SELECT reset_attempts FROM users WHERE id = ?');
            $stmt->bind_param('i', $uid);
            $stmt->execute();
            $attemptsRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            $attempts = (int)$attemptsRow['reset_attempts'];

            if ($attempts >= 5) {
                $clear = $koneksi->prepare("
                    UPDATE users
                    SET reset_token_hash = NULL, reset_expires = NULL, reset_attempts = 0
                    WHERE id = ?
                ");
                $clear->bind_param('i', $uid);
                $clear->execute();
                $clear->close();

                $step = 1;
                $pesan = 'Kode salah 5 kali. Mulai kembali proses pemulihan untuk meminta kode baru.';
            } else {
                $user_found = ['id' => $uid];
                $step = 3;
                $pesan = 'Kode verifikasi salah. Sisa percobaan: ' . (5 - $attempts) . '.';
            }
        }
    } else {
        $token_mentah = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token_mentah);

        $upd = $koneksi->prepare("
            UPDATE users
            SET reset_token_hash = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 15 MINUTE),
                reset_attempts = 0, reset_sent_at = NULL
            WHERE id = ?
        ");
        $upd->bind_param('si', $token_hash, $uid);
        $upd->execute();
        $upd->close();

        $link_reset = './?token=' . urlencode($token_mentah);
        $sukses = true;
        $pesan = 'Email berhasil diverifikasi. Tautan reset sandi berlaku selama 15 menit.';
    }
}
