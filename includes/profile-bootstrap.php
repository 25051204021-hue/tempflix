<?php
require dirname(__DIR__) . '/database.php';
require dirname(__DIR__) . '/security.php';
require dirname(__DIR__) . '/membership_helper.php';
require dirname(__DIR__) . '/age_gate.php';
wajibLogin();
wajibLanggananAktif();

$userId           = (int)$_SESSION['user_id'];
$activeProfile    = (string)$_SESSION['username'];
$pesan            = "";
$sukses           = false;
$activeTab        = $_GET['tab'] ?? 'avatar';
$usernameTersedia = false;
$calonUsername    = "";

// Profil awal dibuat otomatis ketika akun belum memiliki data profil.
$stmtProf = $pdo->prepare("
    SELECT id, profile_name AS name, avatar_url
    FROM profiles
    WHERE user_id = :uid
    ORDER BY id ASC
    LIMIT 1
");
$stmtProf->execute(['uid' => $userId]);
$profile = $stmtProf->fetch();

if (!$profile) {
    $umurDefault = ambilUmurPenggunaAktif($pdo, $userId);
    $kidsDefault = ($umurDefault <= 13) ? 1 : 0;

    $ins = $pdo->prepare("
        INSERT IGNORE INTO profiles (user_id, profile_name, name, is_kids, age, avatar_url)
        VALUES (:uid, :pname, :name, :kids, :age, NULL)
    ");
    $ins->execute([
        'uid'   => $userId,
        'pname' => $activeProfile,
        'name'  => $activeProfile,
        'kids'  => $kidsDefault,
        'age'   => $umurDefault
    ]);

    $stmtProf->execute(['uid' => $userId]);
    $profile = $stmtProf->fetch() ?: [];
}

$profileId     = (int)($profile['id'] ?? 0);
$currentAvatar = (string)($profile['avatar_url'] ?? '');
$currentAge    = ambilUmurPenggunaAktif($pdo, $userId);
$currentIsKids = $currentAge <= 13 ? 1 : 0;
if ($profileId > 0) {
    $_SESSION['profile_id'] = $profileId;
}

// Data pertanyaan keamanan akun untuk formulir pengaturan profil.
$stmtUser = $koneksi->prepare("SELECT email, security_question FROM users WHERE id = ?");
$stmtUser->bind_param("i", $userId);
$stmtUser->execute();
$userInfo = $stmtUser->get_result()->fetch_assoc();
$stmtUser->close();

$daftar_pertanyaan = daftarPertanyaanKeamanan();

// Preset Avatar SVG
$presetAvatars = [
    "Merah Klasik" => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect width="120" height="120" rx="12" fill="#e50914"/><circle cx="60" cy="46" r="20" fill="#fff"/><path d="M24 104c6-20 22-30 36-30s30 10 36 30" fill="#fff"/></svg>'),
    "Biru Malam"   => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect width="120" height="120" rx="12" fill="#1d4ed8"/><circle cx="60" cy="46" r="20" fill="#e0f2fe"/><path d="M24 104c6-20 22-30 36-30s30 10 36 30" fill="#e0f2fe"/></svg>'),
    "Hijau Zamrud" => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect width="120" height="120" rx="12" fill="#047857"/><circle cx="60" cy="46" r="20" fill="#d1fae5"/><path d="M24 104c6-20 22-30 36-30s30 10 36 30" fill="#d1fae5"/></svg>'),
    "Ungu Senja"   => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect width="120" height="120" rx="12" fill="#6d28d9"/><circle cx="60" cy="46" r="20" fill="#ede9fe"/><path d="M24 104c6-20 22-30 36-30s30 10 36 30" fill="#ede9fe"/></svg>'),
    "Emas Hangat"  => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect width="120" height="120" rx="12" fill="#b45309"/><circle cx="60" cy="46" r="20" fill="#fef3c7"/><path d="M24 104c6-20 22-30 36-30s30 10 36 30" fill="#fef3c7"/></svg>'),
];
