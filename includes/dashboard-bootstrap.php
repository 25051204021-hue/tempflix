<?php
require dirname(__DIR__) . '/database.php';
require dirname(__DIR__) . '/security.php';
require dirname(__DIR__) . '/membership_helper.php';
require dirname(__DIR__) . '/age_gate.php';
wajibLogin();
wajibLanggananAktif();

$userId        = (int)$_SESSION['user_id'];
$activeProfile = $_SESSION['username'];
$userRole      = $_SESSION['role'] ?? 'user';

// Profil pertama dibuat otomatis untuk akun lama yang belum memiliki profil.
$stmtProf = $pdo->prepare("
    SELECT id, COALESCE(NULLIF(profile_name, ''), name) AS display_name, avatar_url, is_kids, age
    FROM profiles
    WHERE user_id = :uid
    ORDER BY id ASC
    LIMIT 1
");
$stmtProf->execute(['uid' => $userId]);
$profileRow = $stmtProf->fetch();

if (!$profileRow) {
    $accountAge = ambilUmurPenggunaAktif($pdo, $userId);
    $insProf = $pdo->prepare("
        INSERT IGNORE INTO profiles (user_id, profile_name, name, avatar_url, is_kids, age)
        VALUES (:uid, :pname, :name, NULL, :kids, :age)
    ");
    $insProf->execute([
        'uid'   => $userId,
        'pname' => $activeProfile,
        'name'  => $activeProfile,
        'kids'  => $accountAge <= 13 ? 1 : 0,
        'age'   => $accountAge
    ]);

    $stmtProf->execute(['uid' => $userId]);
    $profileRow = $stmtProf->fetch();
}

$profileId     = (int)($profileRow['id'] ?? 0);
$activeProfile = $profileRow['display_name'] ?? $activeProfile;
$profileAvatar = (string)($profileRow['avatar_url'] ?? '');
$profileAge    = ambilUmurPenggunaAktif($pdo, $userId);
$profileIsKids = $profileAge <= 13 ? 1 : 0;
$_SESSION['profile_id'] = $profileId;

// Episode dikelompokkan ke series agar dapat ditampilkan bersama data katalog.
$allEpisodesRows = $pdo->query("
    SELECT id, content_id, season_number, episode_number, title, duration_minutes
    FROM episodes
    ORDER BY season_number ASC, episode_number ASC, id ASC
")->fetchAll();

$episodesByContent = [];
foreach ($allEpisodesRows as $epRow) {
    $cid = (int)$epRow['content_id'];
    $episodesByContent[$cid][] = [
        'id'               => (int)$epRow['id'],
        'season_number'    => (int)$epRow['season_number'],
        'episode_number'   => (int)$epRow['episode_number'],
        'title'            => $epRow['title'],
        'duration_minutes' => (int)$epRow['duration_minutes']
    ];
}
