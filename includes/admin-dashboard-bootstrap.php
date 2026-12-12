<?php
// Menyiapkan akses admin, koneksi, dan fungsi pendukung untuk panel pengelolaan.
require dirname(__DIR__) . '/database.php';
require dirname(__DIR__) . '/security.php';
wajibAdmin();

$pesan = "";
$sukses = false;
$admin_id = (int)$_SESSION['user_id'];

function buatSlugKonten(string $teks): string {
    $teks = strtolower(trim($teks));
    $teks = preg_replace('/[^a-z0-9\s-]/', '', $teks);
    $teks = preg_replace('/[\s-]+/', '-', $teks);
    return trim($teks, '-') ?: 'konten-' . time();
}

function uploadVideoLokal(array $file, string &$errorMsg): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errorMsg = "Gagal mengunggah file video (kode error: " . (int)$file['error'] . ").";
        return null;
    }

    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowedExt = ['mp4', 'webm', 'ogg'];
    if (!in_array($ext, $allowedExt, true)) {
        $errorMsg = "Format video harus MP4, WebM, atau OGG.";
        return null;
    }

    $maxBytes = (int)(getenv('TEMPFLIX_MAX_VIDEO_UPLOAD_BYTES') ?: 2147483648);
    $size = (int)($file['size'] ?? 0);
    if ($size < 1 || $size > $maxBytes || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $errorMsg = "Ukuran atau sumber file video tidak valid.";
        return null;
    }

    $handle = fopen($file['tmp_name'], 'rb');
    $signature = $handle ? fread($handle, 16) : false;
    if (is_resource($handle)) {
        fclose($handle);
    }
    $validSignature = $signature !== false && (
        ($ext === 'mp4' && substr($signature, 4, 4) === 'ftyp')
        || ($ext === 'webm' && substr($signature, 0, 4) === "\x1A\x45\xDF\xA3")
        || ($ext === 'ogg' && substr($signature, 0, 4) === 'OggS')
    );
    if (!$validSignature) {
        $errorMsg = "Isi file tidak cocok dengan format video yang dipilih.";
        return null;
    }

    $targetDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Videos';
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        $errorMsg = "Tidak dapat membuat folder penyimpanan video.";
        return null;
    }

    $namaFile = 'video-' . bin2hex(random_bytes(16)) . '.' . $ext;
    $tujuanFisik = $targetDir . DIRECTORY_SEPARATOR . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $tujuanFisik)) {
        $errorMsg = "Tidak dapat memindahkan file video ke folder Videos/.";
        return null;
    }

    return 'Videos/' . $namaFile;
}

function uploadContentImage(array $file, string $assetDirectory, string &$errorMsg): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errorMsg = "Gagal mengunggah file gambar.";
        return null;
    }

    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowedMimeTypes = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'gif' => ['image/gif']
    ];
    $tmpName = $file['tmp_name'] ?? '';
    $size = (int)($file['size'] ?? 0);
    if (!isset($allowedMimeTypes[$ext])
        || $size < 1
        || $size > 5 * 1024 * 1024
        || $tmpName === ''
        || !is_uploaded_file($tmpName)
        || !is_array($imageInfo = @getimagesize($tmpName))
        || !in_array(($imageInfo['mime'] ?? ''), $allowedMimeTypes[$ext], true)
        || (int)($imageInfo[0] ?? 0) < 1
        || (int)($imageInfo[1] ?? 0) < 1
        || (int)$imageInfo[0] * (int)$imageInfo[1] > 16000000) {
        $errorMsg = "Gambar harus JPG, PNG, WEBP, atau GIF yang valid, maksimal 5 MB.";
        return null;
    }

    $assetNames = [
        'posters' => 'poster',
        'backdrops' => 'backdrop'
    ];
    if (!isset($assetNames[$assetDirectory])) {
        $errorMsg = "Lokasi penyimpanan gambar tidak valid.";
        return null;
    }

    $targetDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . $assetDirectory;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        $errorMsg = "Tidak dapat membuat folder penyimpanan gambar.";
        return null;
    }

    $fileName = $assetNames[$assetDirectory] . '-' . bin2hex(random_bytes(16)) . '.' . $ext;
    $targetPath = $targetDir . DIRECTORY_SEPARATOR . $fileName;
    if (!move_uploaded_file($tmpName, $targetPath)) {
        $errorMsg = "Tidak dapat menyimpan file gambar ke server.";
        return null;
    }

    return 'assets/' . $assetDirectory . '/' . $fileName;
}

function validPathVideoLokal(string $path): bool {
    $path = str_replace('\\', '/', trim($path));
    return strpos($path, '..') === false
        && preg_match('#\A/?Videos/[A-Za-z0-9._-]+\.(mp4|webm|ogg)\z#i', $path) === 1;
}

function simpanGenreKonten(PDO $pdo, int $contentId, array $genreIds): void {
    $del = $pdo->prepare("DELETE FROM content_genres WHERE content_id = :cid");
    $del->execute(['cid' => $contentId]);

    $cleanIds = array_unique(array_filter(array_map('intval', $genreIds), fn($id) => $id > 0));
    if (empty($cleanIds)) {
        return;
    }

    $ins = $pdo->prepare("INSERT IGNORE INTO content_genres (content_id, genre_id) VALUES (:cid, :gid)");
    foreach ($cleanIds as $gid) {
        $ins->execute(['cid' => $contentId, 'gid' => $gid]);
    }
}
