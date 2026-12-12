<?php
// Mencatat satu penayangan ketika pengguna memulai pemutaran konten.
require __DIR__ . '/database.php';
require __DIR__ . '/security.php';
require __DIR__ . '/membership_helper.php';

if (empty($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
    http_response_code(401);
    exit;
}
wajibLanggananAktif();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

verifikasiCsrf();

$contentId = (int)($_POST['content_id'] ?? 0);
$episodeId = isset($_POST['episode_id']) && $_POST['episode_id'] !== ''
    ? (int)$_POST['episode_id']
    : null;

if ($contentId <= 0 || ($episodeId !== null && $episodeId <= 0)) {
    http_response_code(400);
    exit;
}

if ($episodeId !== null) {
    $stmtEpisode = $pdo->prepare("
        SELECT 1
        FROM episodes
        WHERE id = :episode_id AND content_id = :content_id
        LIMIT 1
    ");
    $stmtEpisode->execute([
        'episode_id' => $episodeId,
        'content_id' => $contentId
    ]);

    if (!$stmtEpisode->fetchColumn()) {
        http_response_code(400);
        exit;
    }
}

$stmtView = $pdo->prepare("
    UPDATE contents
    SET view_count = view_count + 1
    WHERE id = :content_id
");
$stmtView->execute(['content_id' => $contentId]);

if ($stmtView->rowCount() !== 1) {
    http_response_code(404);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['status' => 'ok']);
