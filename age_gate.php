<?php
declare(strict_types=1);
if (!function_exists('validasiTahunLahir')) {

// Menghitung umur akun dari tahun lahir dan membatasi akses berdasarkan rating.

function validasiTahunLahir($inputTahun, ?int &$tahunValid): ?string
{
    $tahunMax = (int)date('Y') - 5; // minimal umur 5 tahun
    $tahunMin = (int)date('Y') - 120;

    if ($inputTahun === null || trim((string)$inputTahun) === '') {
        return "Tahun lahir wajib diisi.";
    }
    if (filter_var($inputTahun, FILTER_VALIDATE_INT) === false) {
        return "Tahun lahir harus berupa angka yang valid.";
    }
    $tahun = (int)$inputTahun;
    if ($tahun < $tahunMin || $tahun > $tahunMax) {
        return "Tahun lahir harus berada di antara {$tahunMin} dan {$tahunMax}.";
    }

    $tahunValid = $tahun;
    return null;
}

function ratingKeUmurMinimal(?string $rating): int
{
    $bersih = strtoupper(trim((string)$rating));
    if (in_array($bersih, ['R', 'NC-17', 'TV-MA'], true)) {
        return 18;
    }
    if (preg_match('/(\d{1,2})\s*\+?/', $bersih, $cocok)) {
        return (int)$cocok[1] >= 14 ? 18 : 13;
    }
    return 13;
}

function ambilUmurPenggunaAktif(PDO $pdo, int $userId): int
{
    $stmtU = $pdo->prepare("SELECT birth_year FROM users WHERE id = :uid LIMIT 1");
    $stmtU->execute(['uid' => $userId]);
    $user = $stmtU->fetch();
    return $user && !empty($user['birth_year'])
        ? max(1, min(120, (int)date('Y') - (int)$user['birth_year']))
        : 13;
}

function bolehAksesRating(int $umurPengguna, ?string $ageRating): array
{
    $minimal = ratingKeUmurMinimal($ageRating);
    if ($minimal === 18 && $umurPengguna < 18) {
        return [
            'allowed' => false,
            'min_age' => 18,
            'reason'  => "Dibatasi usia: konten rating 18+ hanya tersedia untuk akun berusia minimal 18 tahun (umur akun Anda: {$umurPengguna} tahun)."
        ];
    }
    return ['allowed' => true, 'min_age' => $minimal === 18 ? 18 : 0, 'reason' => ''];
}

function bolehAksesKonten(int $umurPengguna, ?string $ageRating, int $isKidsContent): array
{
    $ratingAccess = bolehAksesRating($umurPengguna, $ageRating);
    if (!$ratingAccess['allowed']) {
        return $ratingAccess;
    }
    if ($umurPengguna <= 13 && $isKidsContent !== 1) {
        return [
            'allowed' => false,
            'min_age' => 0,
            'reason'  => 'Konten ini tidak termasuk kategori konten anak dan dibatasi oleh Mode Anak.'
        ];
    }
    return $ratingAccess;
}
}
