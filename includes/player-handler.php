<?php
require dirname(__DIR__) . '/database.php';
require dirname(__DIR__) . '/security.php';
require dirname(__DIR__) . '/membership_helper.php';
require dirname(__DIR__) . '/age_gate.php';
wajibLogin();
wajibLanggananAktif();

$userId    = (int)$_SESSION['user_id'];
$profileId = (int)($_SESSION['profile_id'] ?? 0);

// Profil pertama digunakan jika sesi belum menyimpan ID profil aktif.
if ($profileId <= 0) {
    $stmtProf = $pdo->prepare("SELECT id FROM profiles WHERE user_id = :uid ORDER BY id ASC LIMIT 1");
    $stmtProf->execute(['uid' => $userId]);
    $profileId = (int)$stmtProf->fetchColumn();
    $_SESSION['profile_id'] = $profileId;
}

$contentId          = (int)($_GET['id'] ?? 0);
$requestedEpisodeId = (int)($_GET['episode_id'] ?? 0);

if ($contentId <= 0) {
    $_SESSION['tf_view'] = 'dashboard';
    header('Location: ./');
    exit;
}

// Metadata konten dan genrenya untuk halaman pemutar.
$stmtContent = $pdo->prepare("
    SELECT c.*, COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genres_text
    FROM contents c
    LEFT JOIN content_genres cg ON cg.content_id = c.id
    LEFT JOIN genres g ON g.id = cg.genre_id
    WHERE c.id = :id
    GROUP BY c.id
    LIMIT 1
");
$stmtContent->execute(['id' => $contentId]);
$content = $stmtContent->fetch();

if (!$content) {
    http_response_code(404);
    exit('Konten tidak ditemukan.');
}

$ageAccess = bolehAksesKonten(
    ambilUmurPenggunaAktif($pdo, $userId),
    (string)$content['age_rating'],
    (int)($content['is_kids'] ?? 0)
);
if (!$ageAccess['allowed']) {
    http_response_code(403);
    exit(e($ageAccess['reason']));
}

$stmtWatchlist = $pdo->prepare("
    SELECT 1
    FROM watchlists
    WHERE profile_id = :profile_id AND content_id = :content_id
    LIMIT 1
");
$stmtWatchlist->execute([
    'profile_id' => $profileId,
    'content_id' => $contentId
]);
$isInMyList = (bool)$stmtWatchlist->fetchColumn();

// Riwayat terakhir menentukan episode dan posisi pemutaran yang dilanjutkan.
$stmtHistory = $pdo->prepare("
    SELECT episode_id, progress_seconds
    FROM watch_history
    WHERE profile_id = :pid AND content_id = :cid
    ORDER BY updated_at DESC, id DESC
    LIMIT 1
");
$stmtHistory->execute(['pid' => $profileId, 'cid' => $contentId]);
$historyRow = $stmtHistory->fetch();

// Episode dan sumber videonya dimuat untuk konten bertipe series.
$episodes      = [];
$activeEpisode = null;
$prevEpisode   = null;
$nextEpisode   = null;
$sourceVariants = [
    'main' => trim((string)($content['video_url'] ?? '')),
    '360p' => trim((string)($content['video_url_360p'] ?? '')),
    '720p' => trim((string)($content['video_url_720p'] ?? '')),
    '1080p' => trim((string)($content['video_url_1080p'] ?? ''))
];
$videoSource = '';
$resumeSeconds = 0;

if ($content['content_type'] === 'series') {
    $stmtEp = $pdo->prepare("
        SELECT id, content_id, season_number, episode_number, title, duration_minutes, video_url,
               video_url_360p, video_url_720p, video_url_1080p
        FROM episodes
        WHERE content_id = :cid
        ORDER BY season_number ASC, episode_number ASC, id ASC
    ");
    $stmtEp->execute(['cid' => $contentId]);
    $episodes = $stmtEp->fetchAll();

    if (!empty($episodes)) {
        // Episode dari URL diutamakan, lalu riwayat terakhir, lalu episode pertama.
        $targetEpId = $requestedEpisodeId > 0
            ? $requestedEpisodeId
            : (int)($historyRow['episode_id'] ?? 0);

        $activeIndex = 0;
        if ($targetEpId > 0) {
            foreach ($episodes as $idx => $ep) {
                if ((int)$ep['id'] === $targetEpId) {
                    $activeIndex = $idx;
                    break;
                }
            }
        }

        $activeEpisode = $episodes[$activeIndex];
        $sourceVariants = [
            'main' => trim((string)($activeEpisode['video_url'] ?? '')),
            '360p' => trim((string)($activeEpisode['video_url_360p'] ?? '')),
            '720p' => trim((string)($activeEpisode['video_url_720p'] ?? '')),
            '1080p' => trim((string)($activeEpisode['video_url_1080p'] ?? ''))
        ];
        $prevEpisode   = $episodes[$activeIndex - 1] ?? null;
        $nextEpisode   = $episodes[$activeIndex + 1] ?? null;

        if ($historyRow && (int)$historyRow['episode_id'] === (int)$activeEpisode['id']) {
            $resumeSeconds = (int)$historyRow['progress_seconds'];
        }
    }
} elseif ($historyRow) {
    $resumeSeconds = (int)$historyRow['progress_seconds'];
}

$selectedVideoQuality = '';
foreach (['1080p', '720p', '360p'] as $quality) {
    if ($sourceVariants[$quality] !== '') {
        $selectedVideoQuality = $quality;
        break;
    }
}
$availableVideoQualities = array_filter($sourceVariants, static function (string $source, string $quality): bool {
    return $quality !== 'main' && $source !== '';
}, ARRAY_FILTER_USE_BOTH);

$streamQuery = 'content_id=' . $contentId;
if ($activeEpisode) {
    $streamQuery .= '&episode_id=' . (int)$activeEpisode['id'];
}
$selectedStreamQuality = $selectedVideoQuality !== '' ? $selectedVideoQuality : 'main';
$videoSource = 'stream.php?' . $streamQuery . '&quality=' . rawurlencode($selectedStreamQuality);
$videoSources = [];
foreach ($availableVideoQualities as $quality => $_source) {
    $videoSources[$quality] = 'stream.php?' . $streamQuery . '&quality=' . rawurlencode($quality);
}
$availableVideoQualities = array_filter($videoSources, static function (string $source): bool {
    return $source !== '';
});

// Formulir komentar diproses setelah pemeriksaan token CSRF.
$pesanKomentar = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {
    verifikasiCsrf();
    $teksKomentar = trim($_POST['comment_text'] ?? '');
    if ($teksKomentar !== '') {
        try {
            $insCom = $pdo->prepare("
                INSERT INTO comments (content_id, user_id, comment_text)
                VALUES (:cid, :uid, :txt)
            ");
            $insCom->execute([
                'cid' => $contentId,
                'uid' => $userId,
                'txt' => $teksKomentar
            ]);
            $redirectUrl = './';
            header('Location: ' . $redirectUrl);
            exit;
        } catch (PDOException $e) {
            $pesanKomentar = 'Gagal menyimpan komentar. Pastikan kolom id pada tabel comments sudah AUTO_INCREMENT.';
        }
    } else {
        $pesanKomentar = 'Komentar tidak boleh kosong.';
    }
}

// Komentar terbaru ditampilkan bersama halaman pemutar.
$stmtComments = $pdo->prepare("
    SELECT cm.comment_text, cm.created_at, COALESCE(u.username, u.full_name, 'User') AS author
    FROM comments cm
    JOIN users u ON u.id = cm.user_id
    WHERE cm.content_id = :cid
    ORDER BY cm.created_at DESC
");
$stmtComments->execute(['cid' => $contentId]);
$commentsList = $stmtComments->fetchAll();

// Kelompokkan episode per season untuk tampilan UI yang rapi
$episodesBySeason = [];
foreach ($episodes as $ep) {
    $sNum = (int)$ep['season_number'];
    $episodesBySeason[$sNum][] = $ep;
}
?>
