<?php
// A. Manajemen User
    if (isset($_POST['ubah_role']) || isset($_POST['hapus_user'])) {
        $target_id = (int)($_POST['target_id'] ?? 0);

        if ($target_id === $admin_id) {
            $pesan = "Anda tidak dapat mengubah role atau menghapus akun Anda sendiri.";
        } elseif (isset($_POST['ubah_role'])) {
            $role_baru = ($_POST['role_baru'] === 'admin') ? 'admin' : 'user';
            $upd = $koneksi->prepare("UPDATE users SET role = ? WHERE id = ?");
            $upd->bind_param("si", $role_baru, $target_id);
            $upd->execute();
            $upd->close();
            $sukses = true;
            $pesan = "Role pengguna berhasil diperbarui menjadi " . $role_baru . ".";
        } elseif (isset($_POST['hapus_user'])) {
            $del = $koneksi->prepare("DELETE FROM users WHERE id = ?");
            $del->bind_param("i", $target_id);
            $del->execute();
            $del->close();
            $sukses = true;
            $pesan = "Akun pengguna berhasil dihapus.";
        }
    }

    