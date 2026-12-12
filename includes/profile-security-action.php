<?php
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
// 4. PROSES PERBARUI PERTANYAAN KEAMANAN
    if (isset($_POST['ubah_keamanan'])) {
        $activeTab      = 'keamanan';
        $password_verif = $_POST['password_verif'] ?? '';
        $pertanyaanBaru = trim($_POST['security_question'] ?? '');
        $jawabanBaru    = strtolower(trim($_POST['security_answer'] ?? ''));

        if (!in_array($pertanyaanBaru, $daftar_pertanyaan, true)) {
            $pesan = "Pilih salah satu pertanyaan keamanan.";
        } elseif ($jawabanBaru === '') {
            $pesan = "Jawaban keamanan baru tidak boleh kosong.";
        } else {
            $stmt = $koneksi->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password_verif, $user['password_hash'])) {
                $hashJawaban = password_hash($jawabanBaru, PASSWORD_DEFAULT);
                $upd = $koneksi->prepare("UPDATE users SET security_question = ?, security_answer_hash = ? WHERE id = ?");
                $upd->bind_param("ssi", $pertanyaanBaru, $hashJawaban, $userId);
                $upd->execute();
                $upd->close();

                $userInfo['security_question'] = $pertanyaanBaru;
                $sukses = true;
                $pesan = "Pertanyaan & jawaban keamanan berhasil diperbarui.";
            } else {
                $pesan = "Sandi konfirmasi salah.";
            }
        }
    }

}
