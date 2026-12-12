<?php
// Menambahkan judul ke My List atau menghapusnya berdasarkan aksi pengguna.
require __DIR__ . '/database.php';
require __DIR__ . '/security.php';
require __DIR__ . '/membership_helper.php';
wajibLogin();
wajibLanggananAktif();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

verifikasiCsrf();

$profileId = (int)($_SESSION['profile_id'] ?? 0);
$contentId = (int)($_POST['content_id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($profileId <= 0 || $contentId <= 0 || !in_array($action, ['add', 'remove'], true)) {
    http_response_code(400);
    exit;
}

$stmtContent = $pdo->prepare('SELECT 1 FROM contents WHERE id = :content_id LIMIT 1');
$stmtContent->execute(['content_id' => $contentId]);
if (!$stmtContent->fetchColumn()) {
    http_response_code(404);
    exit;
}

if ($action === 'add') {
    $stmt = $pdo->prepare("
        INSERT INTO watchlists (profile_id, content_id)
        VALUES (:profile_id, :content_id)
        ON DUPLICATE KEY UPDATE added_at = CURRENT_TIMESTAMP
    ");
    $stmt->execute([
        'profile_id' => $profileId,
        'content_id' => $contentId
    ]);
    $saved = true;
} else {
    $stmt = $pdo->prepare("
        DELETE FROM watchlists
        WHERE profile_id = :profile_id AND content_id = :content_id
    ");
    $stmt->execute([
        'profile_id' => $profileId,
        'content_id' => $contentId
    ]);
    $saved = false;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['status' => 'ok', 'saved' => $saved]);
