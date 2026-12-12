<?php
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
// 3. PROSES GANTI PASSWORD
    if (isset($_POST['ubah_password'])) {
        $activeTab      = 'password';
        $password_lama  = $_POST['password_lama'] ?? '';
        $password_baru  = $_POST['password_baru'] ?? '';
        $password_baru2 = $_POST['password_baru2'] ?? '';

        if (strlen($password_baru) < 8) {
            $pesan = "Password baru minimal 8 karakter.";
        } elseif ($password_baru !== $password_baru2) {
            $pesan = "Password baru dan konfirmasi tidak cocok.";
        } else {
            $stmt = $koneksi->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password_lama, $user['password_hash'])) {
                $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
                $upd = $koneksi->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $upd->bind_param("si", $hash_baru, $userId);
                $upd->execute();
                $upd->close();

                session_regenerate_id(true);
                $sukses = true;
                $pesan = "Password akun berhasil diubah.";
            } else {
                $pesan = "Password lama tidak sesuai.";
            }
        }
    }

    
}
