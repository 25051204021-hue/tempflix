<?php
// Memvalidasi data pendaftaran dan menyimpan akun pengguna baru.

$pesan = '';
$sukses = false;
$username_input = '';
$email_input = '';
$birth_year_input = '';
$pertanyaan = '';
$daftar_pertanyaan = daftarPertanyaanKeamanan();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Register'])) {
    verifikasiCsrf();

    $username_input = trim($_POST['username'] ?? '');
    $email_input = trim($_POST['email'] ?? '');
    $birth_year_input = trim($_POST['birth_year'] ?? '');
    $password = $_POST['password'] ?? '';
    $pertanyaan = trim($_POST['security_question'] ?? '');
    $jawaban = strtolower(trim($_POST['security_answer'] ?? ''));

    $tahunValid = null;
    $errTahun = validasiTahunLahir($birth_year_input, $tahunValid);

    if (strlen($username_input) < 3) {
        $pesan = 'Username minimal 3 karakter.';
    } elseif (!filter_var($email_input, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } elseif ($errTahun !== null) {
        $pesan = $errTahun;
    } elseif (strlen($password) < 8) {
        $pesan = 'Sandi minimal 8 karakter.';
    } elseif (!in_array($pertanyaan, $daftar_pertanyaan, true)) {
        $pesan = 'Pilih salah satu pertanyaan keamanan.';
    } elseif ($jawaban === '') {
        $pesan = 'Jawaban keamanan wajib diisi untuk pemulihan akun jika lupa sandi.';
    } else {
        $stmt = $koneksi->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username_input, $email_input);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $pesan = 'Username atau email sudah terdaftar, silakan gunakan yang lain.';
        } else {
            $hash_sandi = password_hash($password, PASSWORD_DEFAULT);
            $hash_jawaban = password_hash($jawaban, PASSWORD_DEFAULT);

            try {
                $insert = $koneksi->prepare("
                    INSERT INTO users (
                        username, email, birth_year, password_hash, full_name,
                        security_question, security_answer_hash, role
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, 'user')
                ");
                $insert->bind_param(
                    'ssissss',
                    $username_input,
                    $email_input,
                    $tahunValid,
                    $hash_sandi,
                    $username_input,
                    $pertanyaan,
                    $hash_jawaban
                );
                $insert->execute();
                $newUserId = (int)$koneksi->insert_id;
                $insert->close();

                $umurAwal = max(1, min(120, (int)date('Y') - $tahunValid));
                $isKidsAwal = ($umurAwal <= 13) ? 1 : 0;

                $stmtProf = $pdo->prepare("
                    INSERT INTO profiles (user_id, profile_name, name, is_kids, age, avatar_url)
                    VALUES (:uid, :pname, :name, :kids, :age, NULL)
                ");
                $stmtProf->execute([
                    'uid' => $newUserId,
                    'pname' => $username_input,
                    'name' => $username_input,
                    'kids' => $isKidsAwal,
                    'age' => $umurAwal
                ]);

                $sukses = true;
                $pesan = 'Akun berhasil dibuat untuk ' . e($username_input) . '.';
                $username_input = '';
                $email_input = '';
                $birth_year_input = '';
                $pertanyaan = '';
            } catch (mysqli_sql_exception $e) {
                error_log('TEMPFLIX gagal menyimpan akun: ' . $e->getMessage());
                $pesan = 'Gagal menyimpan akun. Pastikan migrasi database_registration_profile_update.sql sudah dijalankan.';
            } catch (PDOException $e) {
                $cleanup = $koneksi->prepare('DELETE FROM users WHERE id = ?');
                $cleanup->bind_param('i', $newUserId);
                $cleanup->execute();
                $cleanup->close();

                error_log('TEMPFLIX gagal membuat profil awal; akun dibatalkan: ' . $e->getMessage());
                $pesan = 'Profil awal gagal disimpan. Jalankan migrasi database_registration_profile_update.sql lalu coba lagi.';
            }
        }
        $stmt->close();
    }
}
