<?php
// Daftar genre awal tersedia agar formulir konten tetap memiliki pilihan.
$allGenres = $pdo->query("SELECT id, name FROM genres ORDER BY name ASC")->fetchAll();
if (empty($allGenres)) {
    $pdo->exec("INSERT IGNORE INTO genres (name) VALUES ('Action'), ('Sci-Fi'), ('Drama'), ('Thriller'), ('Comedy')");
    $allGenres = $pdo->query("SELECT id, name FROM genres ORDER BY name ASC")->fetchAll();
}

// Data Form Edit Konten
$editingContent = null;
$activeGenreIds = [];
$editVideoId = isset($_GET['edit_video']) ? (int)$_GET['edit_video'] : 0;

if ($editVideoId > 0) {
    $stmtEdit = $pdo->prepare("SELECT * FROM contents WHERE id = :id LIMIT 1");
    $stmtEdit->execute(['id' => $editVideoId]);
    $editingContent = $stmtEdit->fetch() ?: null;

    if ($editingContent) {
        $stmtG = $pdo->prepare("SELECT genre_id FROM content_genres WHERE content_id = :cid");
        $stmtG->execute(['cid' => $editVideoId]);
        $activeGenreIds = array_map('intval', $stmtG->fetchAll(PDO::FETCH_COLUMN));
    }
}

// Data Form Edit Episode
$editingEpisode = null;
$editEpisodeId = isset($_GET['edit_episode']) ? (int)$_GET['edit_episode'] : 0;

if ($editEpisodeId > 0) {
    $stmtEditEp = $pdo->prepare("SELECT * FROM episodes WHERE id = :id LIMIT 1");
    $stmtEditEp->execute(['id' => $editEpisodeId]);
    $editingEpisode = $stmtEditEp->fetch() ?: null;
}

// Data pengguna, konten, series, dan episode untuk tabel panel admin.
$result = $koneksi->query("SELECT id, username, role, created_at FROM users ORDER BY id ASC");

$contentsList = $pdo->query("
    SELECT c.id, c.title, c.content_type, c.release_year, c.age_rating, c.is_kids,
           c.video_url, c.is_featured, c.is_trending,
           COALESCE(GROUP_CONCAT(g.name ORDER BY g.name SEPARATOR ', '), '-') AS genres_text
    FROM contents c
    LEFT JOIN content_genres cg ON cg.content_id = c.id
    LEFT JOIN genres g ON g.id = cg.genre_id
    GROUP BY c.id
    ORDER BY c.id DESC
")->fetchAll();

$seriesOptions = $pdo->query("
    SELECT id, title, release_year
    FROM contents
    WHERE content_type = 'series'
    ORDER BY title ASC
")->fetchAll();

$episodesList = $pdo->query("
    SELECT e.id, e.content_id, e.season_number, e.episode_number,
           e.title AS episode_title, e.duration_minutes, e.video_url,
           c.title AS series_title
    FROM episodes e
    JOIN contents c ON c.id = e.content_id
    ORDER BY c.title ASC, e.season_number ASC, e.episode_number ASC, e.id ASC
")->fetchAll();
