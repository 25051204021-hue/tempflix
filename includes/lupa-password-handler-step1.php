<?php

function samarkanEmail(string $email): string
{
    [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
    if ($local === '' || $domain === '') {
        return 'alamat email terdaftar';
    }

    return substr($local, 0, 1)
        . str_repeat('*', min(5, max(2, strlen($local) - 1)))
        . '@'
        . $domain;
}

// Tahap 1: Akun dicari dan pertanyaan keamanan ditampilkan.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cek_akun'])) {
    verifikasiCsrf();
    $username_input = trim($_POST['username'] ?? '');

    if ($username_input === '') {
        $pesan = 'Masukkan username akun Anda terlebih dahulu.';
    } else {
        $stmt = $koneksi->prepare("
            SELECT id, username, email, security_question, security_answer_hash
            FROM users
            WHERE username = ?
        ");
        $stmt->bind_param('s', $username_input);
        $stmt->execute();
        $user_found = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user_found) {
            if (empty($user_found['security_answer_hash'])) {
                $pesan = 'Akun ini belum memiliki jawaban keamanan. Hubungi admin untuk bantuan.';
            } else {
                $step = 2;
            }
        } else {
            $pesan = 'Username tidak ditemukan.';
        }
    }
}
