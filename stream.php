<?php
require __DIR__ . '/database.php';
require __DIR__ . '/security.php';
require __DIR__ . '/membership_helper.php';
require __DIR__ . '/age_gate.php';

if (empty($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
    http_response_code(401);
    exit;
}
if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}
if (!punyaMembershipAktif(
    $pdo,
    (int)($_SESSION['user_id'] ?? 0),
    (string)($_SESSION['role'] ?? 'user')
)) {
    http_response_code(403);
    exit;
}

$contentId = filter_input(INPUT_GET, 'content_id', FILTER_VALIDATE_INT);
$episodeId = filter_input(INPUT_GET, 'episode_id', FILTER_VALIDATE_INT);
$quality = (string)($_GET['quality'] ?? 'main');
$allowedQualities = ['main', '360p', '720p', '1080p'];
if (!$contentId || $contentId < 1 || !in_array($quality, $allowedQualities, true)) {
    http_response_code(400);
    exit;
}

$contentStmt = $pdo->prepare("
    SELECT id, content_type, age_rating, is_kids, video_url,
           video_url_360p, video_url_720p, video_url_1080p
    FROM contents
    WHERE id = :id
    LIMIT 1
");
$contentStmt->execute(['id' => $contentId]);
$content = $contentStmt->fetch();
if (!$content) {
    http_response_code(404);
    exit;
}

$ageAccess = bolehAksesKonten(
    ambilUmurPenggunaAktif($pdo, (int)$_SESSION['user_id']),
    (string)$content['age_rating'],
    (int)($content['is_kids'] ?? 0)
);
if (!$ageAccess['allowed']) {
    http_response_code(403);
    exit;
}

$source = $content['video_url'];
if ($content['content_type'] === 'series' && $episodeId !== null) {
    if ($episodeId < 1) {
        http_response_code(400);
        exit;
    }
    $episodeStmt = $pdo->prepare("
        SELECT video_url, video_url_360p, video_url_720p, video_url_1080p
        FROM episodes
        WHERE id = :episode_id AND content_id = :content_id
        LIMIT 1
    ");
    $episodeStmt->execute([
        'episode_id' => $episodeId,
        'content_id' => $contentId
    ]);
    $episode = $episodeStmt->fetch();
    if (!$episode) {
        http_response_code(404);
        exit;
    }
    $source = $episode['video_url'];
} elseif ($episodeId !== null) {
    http_response_code(400);
    exit;
}

if ($quality !== 'main') {
    $sourceColumn = 'video_url_' . $quality;
    $source = $episodeId !== null ? ($episode[$sourceColumn] ?? null) : $content[$sourceColumn];
}

if (!is_string($source)
    || !preg_match('#\A/?Videos/[A-Za-z0-9._-]+\.(mp4|webm|ogg)\z#i', $source)) {
    http_response_code(404);
    exit;
}

$videoRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'Videos');
$videoPath = $videoRoot
    ? realpath($videoRoot . DIRECTORY_SEPARATOR . basename(str_replace('\\', '/', $source)))
    : false;
$normalizedRoot = $videoRoot ? rtrim(str_replace('\\', '/', $videoRoot), '/') . '/' : '';
$normalizedPath = $videoPath ? str_replace('\\', '/', $videoPath) : '';
if (!$videoRoot
    || !$videoPath
    || !is_file($videoPath)
    || strncmp($normalizedPath, $normalizedRoot, strlen($normalizedRoot)) !== 0) {
    http_response_code(404);
    exit;
}

$extension = strtolower(pathinfo($videoPath, PATHINFO_EXTENSION));
$mimeTypes = [
    'mp4' => 'video/mp4',
    'webm' => 'video/webm',
    'ogg' => 'video/ogg'
];
$fileSize = filesize($videoPath);
if ($fileSize === false || $fileSize < 1) {
    http_response_code(404);
    exit;
}

$start = 0;
$end = $fileSize - 1;
$rangeHeader = $_SERVER['HTTP_RANGE'] ?? '';
if ($rangeHeader !== '') {
    if (!preg_match('/\Abytes=(\d*)-(\d*)\z/', $rangeHeader, $range)) {
        http_response_code(416);
        header('Content-Range: bytes */' . $fileSize);
        exit;
    }

    if ($range[1] === '') {
        $suffixLength = (int)$range[2];
        if ($suffixLength < 1) {
            http_response_code(416);
            header('Content-Range: bytes */' . $fileSize);
            exit;
        }
        $start = max(0, $fileSize - $suffixLength);
    } else {
        $start = (int)$range[1];
        if ($range[2] !== '') {
            $end = min((int)$range[2], $fileSize - 1);
        }
    }

    if ($start > $end || $start >= $fileSize) {
        http_response_code(416);
        header('Content-Range: bytes */' . $fileSize);
        exit;
    }
    http_response_code(206);
    header('Content-Range: bytes ' . $start . '-' . $end . '/' . $fileSize);
}

$length = $end - $start + 1;
header('Content-Type: ' . $mimeTypes[$extension]);
header('Content-Length: ' . $length);
header('Accept-Ranges: bytes');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

if ($_SERVER['REQUEST_METHOD'] === 'HEAD') {
    exit;
}

$file = fopen($videoPath, 'rb');
if ($file === false || fseek($file, $start) !== 0) {
    if (is_resource($file)) {
        fclose($file);
    }
    http_response_code(500);
    exit;
}

session_write_close();
while (ob_get_level() > 0) {
    ob_end_clean();
}
set_time_limit(0);
$remaining = $length;
while ($remaining > 0 && !feof($file)) {
    $chunk = fread($file, min(1024 * 1024, $remaining));
    if ($chunk === false || $chunk === '') {
        break;
    }
    echo $chunk;
    $remaining -= strlen($chunk);
    flush();
}
fclose($file);
