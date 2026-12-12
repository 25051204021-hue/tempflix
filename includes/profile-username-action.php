<?php
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
// 2. PROSES CEK / GANTI USERNAME
    if (isset($_POST['cek_username']) || isset($_POST['ganti_username'])) {
        $activeTab     = 'username';
        $calonUsername = trim($_POST['username_baru'] ?? '');

        if (strlen($calonUsername) < 3) {
            $pesan = "Username baru minimal 3 karakter.";
        } elseif ($calonUsername === $activeProfile) {
            $pesan = "Username baru sama dengan username saat ini.";
        } else {
            $stmt = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $calonUsername);
            $stmt->execute();
            $stmt->store_result();
            $sudah_dipakai = $stmt->num_rows > 0;
            $stmt->close();

            if ($sudah_dipakai) {
                $pesan = 'Username "' . $calonUsername . '" sudah terpakai.';
            } elseif (isset($_POST['cek_username'])) {
                $sukses = true;
                $usernameTersedia = true;
                $pesan = 'Username "' . $calonUsername . '" tersedia! Klik Simpan Username untuk menerapkan.';
            } elseif (isset($_POST['ganti_username'])) {
                $upd = $koneksi->prepare("UPDATE users SET username = ? WHERE id = ?");
                $upd->bind_param("si", $calonUsername, $userId);
                $upd->execute();
                $upd->close();

                $updProf = $koneksi->prepare("UPDATE profiles SET profile_name = ?, name = ? WHERE user_id = ?");
                $updProf->bind_param("ssi", $calonUsername, $calonUsername, $userId);
                $updProf->execute();
                $updProf->close();

                $_SESSION['username'] = $calonUsername;
                $activeProfile = $calonUsername;
                $calonUsername = "";
                $sukses = true;
                $pesan = "Username berhasil diperbarui menjadi " . $activeProfile . ".";
            }
        }
    }

    
}
