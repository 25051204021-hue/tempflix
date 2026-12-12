<?php

// Tahap 2: Setelah jawaban keamanan benar, kode dikirim ke email akun.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verifikasi_jawaban'])) {
    verifikasiCsrf();
    $uid = (int)($_POST['user_id'] ?? 0);
    $jawaban = strtolower(trim($_POST['security_answer'] ?? ''));

    $stmt = $koneksi->prepare("
        SELECT id, username, email, security_question, security_answer_hash,
               security_attempts, security_locked_until > NOW() AS security_locked
        FROM users
        WHERE id = ?
    ");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $user_found = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user_found && (int)$user_found['security_locked'] === 1) {
        $step = 2;
        $pesan = 'Terlalu banyak percobaan. Coba kembali setelah 15 menit.';
    } elseif ($user_found && !empty($user_found['security_answer_hash'])
        && password_verify($jawaban, $user_found['security_answer_hash'])) {
        $kode = (string)random_int(100000, 999999);
        $kode_hash = password_hash($kode, PASSWORD_DEFAULT);

        $upd = $koneksi->prepare("
            UPDATE users
            SET reset_token_hash = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 10 MINUTE),
                reset_attempts = 0, reset_sent_at = NOW(),
                security_attempts = 0, security_locked_until = NULL
            WHERE id = ?
              AND (reset_sent_at IS NULL OR reset_sent_at <= DATE_SUB(NOW(), INTERVAL 60 SECOND))
        ");
        $upd->bind_param('si', $kode_hash, $uid);
        $upd->execute();
        $sent = $upd->affected_rows === 1;
        $upd->close();

        if (!$sent) {
            $step = 2;
            $pesan = 'Tunggu 60 detik sebelum meminta kode email baru.';
        } else {
            try {
                kirimKodeResetPassword($user_found['email'], $kode);
                $step = 3;
                $pesan = 'Kode verifikasi telah dikirim ke '
                    . samarkanEmail($user_found['email'])
                    . '. Kode berlaku 10 menit.';
                $sukses = true;
            } catch (RuntimeException $e) {
                $clear = $koneksi->prepare("
                    UPDATE users
                    SET reset_token_hash = NULL, reset_expires = NULL,
                        reset_attempts = 0, reset_sent_at = NULL
                    WHERE id = ?
                ");
                $clear->bind_param('i', $uid);
                $clear->execute();
                $clear->close();

                error_log('TEMPFLIX gagal mengirim kode reset email: ' . $e->getMessage());
                $pesan = 'Kode verifikasi tidak dapat dikirim. Periksa konfigurasi Gmail SMTP atau hubungi admin.';
            }
        }
    } else {
        $failedAnswer = $koneksi->prepare("
            UPDATE users
            SET security_locked_until = IF(
                    security_attempts >= 4,
                    DATE_ADD(NOW(), INTERVAL 15 MINUTE),
                    security_locked_until
                ),
                security_attempts = LEAST(security_attempts + 1, 5)
            WHERE id = ?
              AND (security_locked_until IS NULL OR security_locked_until <= NOW())
        ");
        $failedAnswer->bind_param('i', $uid);
        $failedAnswer->execute();
        $failedAnswer->close();

        $step = 2;
        $pesan = 'Jawaban keamanan tidak cocok. Silakan coba lagi.';
    }
}
