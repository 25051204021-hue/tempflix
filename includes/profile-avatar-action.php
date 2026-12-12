<?php
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
// 1. PROSES GANTI AVATAR
    if (isset($_POST['simpan_avatar'])) {
        $activeTab = 'avatar';
        $avatarBaru = $currentAvatar;
        $presetInput = $_POST['avatar_preset'] ?? '';
        $isKids = $currentAge <= 13 ? 1 : 0;
        $file = $_FILES['avatar_file'] ?? [];

        if (!is_string($presetInput)) {
            $pesan = "Pilihan avatar tidak valid.";
        } elseif (!empty($file['name']) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $pesan = "Gagal mengunggah file gambar avatar.";
            } else {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                if (!in_array($ext, $allowed, true)) {
                    $pesan = "Format gambar harus JPG, JPEG, PNG, WEBP, atau GIF.";
                } elseif (($file['size'] ?? 0) > 5 * 1024 * 1024) {
                    $pesan = "Ukuran file avatar maksimal 5 MB.";
                } elseif (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])
                    || !is_array($imageInfo = @getimagesize($file['tmp_name']))
                    || !in_array(($imageInfo['mime'] ?? ''), [
                        'image/jpeg', 'image/png', 'image/webp', 'image/gif'
                    ], true)
                    || (int)($imageInfo[0] ?? 0) < 1
                    || (int)($imageInfo[1] ?? 0) < 1
                    || (int)$imageInfo[0] * (int)$imageInfo[1] > 16000000) {
                    $pesan = "Isi file avatar bukan gambar yang valid.";
                } else {
                    $targetDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'avatars';
                    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
                        $pesan = "Tidak dapat membuat folder avatar.";
                    }
                    if ($pesan === '') {
                        $namaFile = 'avatar-' . bin2hex(random_bytes(16)) . '.' . $ext;
                        $tujuan   = $targetDir . DIRECTORY_SEPARATOR . $namaFile;

                        if (move_uploaded_file($file['tmp_name'], $tujuan)) {
                            $avatarBaru = 'assets/avatars/' . $namaFile;
                        } else {
                            $pesan = "Tidak dapat menyimpan file ke folder assets/avatars/.";
                        }
                    }
                }
            }
        } elseif (trim($presetInput) !== '') {
            $presetName = trim($presetInput);
            if (!array_key_exists($presetName, $presetAvatars)) {
                $pesan = "Pilihan avatar tidak valid.";
            } else {
                $avatarBaru = $presetAvatars[$presetName];
            }
        }

        if ($pesan === '') {
            $upd = $pdo->prepare("
                UPDATE profiles
                SET avatar_url = :avatar, age = :age, is_kids = :kids
                WHERE id = :pid AND user_id = :uid
            ");
            $upd->execute([
                'avatar' => $avatarBaru !== '' ? $avatarBaru : null,
                'age'    => $currentAge,
                'kids'   => $isKids,
                'pid'    => $profileId,
                'uid'    => $userId
            ]);

            $currentAvatar        = $avatarBaru;
            $currentIsKids        = $isKids;
            $_SESSION['avatar_url'] = $currentAvatar;
            $sukses = true;
            $pesan = "Avatar berhasil diperbarui.";
        }
    }

    
}
