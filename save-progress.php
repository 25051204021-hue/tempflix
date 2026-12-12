<?php
// Menyimpan dan memperbarui posisi terakhir tontonan pengguna.
require 'database.php';
require 'security.php';
require 'membership_helper.php';
wajibLogin();
wajibLanggananAktif();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

verifikasiCsrf();

$profileId       = (int)($_SESSION['profile_id'] ?? 0);
$contentId       = (int)($_POST['content_id'] ?? 0);
$episodeId       = isset($_POST['episode_id']) && $_POST['episode_id'] !== '' ? (int)$_POST['episode_id'] : null;
$progressSeconds = max(0, (int)($_POST['progress_seconds'] ?? 0));
$totalSeconds    = max(1, (int)($_POST['total_seconds'] ?? 1));

if ($profileId <= 0 || $contentId <= 0) {
    http_response_code(400);
    exit;
}

$stmtContent = $pdo->prepare('SELECT 1 FROM contents WHERE id = :content_id LIMIT 1');
$stmtContent->execute(['content_id' => $contentId]);
if (!$stmtContent->fetchColumn()) {
    http_response_code(404);
    exit;
}

if ($episodeId !== null) {
    $stmtEpisode = $pdo->prepare('
        SELECT 1
        FROM episodes
        WHERE id = :episode_id AND content_id = :content_id
        LIMIT 1
    ');
    $stmtEpisode->execute([
        'episode_id' => $episodeId,
        'content_id' => $contentId
    ]);
    if (!$stmtEpisode->fetchColumn()) {
        http_response_code(400);
        exit;
    }
}

$stmt = $pdo->prepare("
    INSERT INTO watch_history (profile_id, content_id, episode_id, episode_key, progress_seconds, total_seconds)
    VALUES (:pid, :cid, :eid, :episode_key, :prog, :tot)
    ON DUPLICATE KEY UPDATE
        episode_id       = VALUES(episode_id),
        episode_key      = VALUES(episode_key),
        progress_seconds = VALUES(progress_seconds),
        total_seconds    = VALUES(total_seconds),
        updated_at       = CURRENT_TIMESTAMP
");
$stmt->execute([
    'pid'  => $profileId,
    'cid'  => $contentId,
    'eid'  => $episodeId,
    'episode_key' => $episodeId ?? 0,
    'prog' => $progressSeconds,
    'tot'  => $totalSeconds
]);

header('Content-Type: application/json');
echo json_encode(['status' => 'ok']);