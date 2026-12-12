<?php
$stmtSavedIds = $pdo->prepare('SELECT content_id FROM watchlists WHERE profile_id = :profile_id');
$stmtSavedIds->execute(['profile_id' => $profileId]);
$savedContentIds = array_fill_keys(
    array_map('intval', $stmtSavedIds->fetchAll(PDO::FETCH_COLUMN)),
    true
);
$markWatchlist = static function (array &$items) use ($savedContentIds): void {
    foreach ($items as &$item) {
        $item['in_my_list'] = isset($savedContentIds[(int)$item['id']]) ? 1 : 0;
    }
    unset($item);
};
$filterKidsCatalog = static function (array $items) use ($profileIsKids): array {
    if ($profileIsKids !== 1) {
        return $items;
    }
    return array_values(array_filter($items, static function (array $item): bool {
        return (int)($item['is_kids'] ?? 0) === 1
            && (string)($item['rating'] ?? '13+') === '13+';
    }));
};

// Riwayat belum selesai dengan satu entri terbaru untuk setiap konten.
$stmtContinue = $pdo->prepare("
    SELECT c.id, c.title, UPPER(c.content_type) AS type, c.release_year AS year,
           c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
           wh.episode_id,
           COALESCE(
               CONCAT('S', e.season_number, ':E', e.episode_number, ' - ', e.title),
               UPPER(c.content_type)
           ) AS episode,
           LEAST(100, ROUND((wh.progress_seconds / NULLIF(wh.total_seconds, 0)) * 100)) AS progress
    FROM watch_history wh
    JOIN contents c ON c.id = wh.content_id
    LEFT JOIN episodes e ON e.id = wh.episode_id
    WHERE wh.profile_id = :profile_id
      AND wh.total_seconds > 0
      AND wh.progress_seconds < wh.total_seconds * 0.9
      AND NOT EXISTS (
          SELECT 1
          FROM watch_history newer
          WHERE newer.profile_id = wh.profile_id
            AND newer.content_id = wh.content_id
            AND newer.total_seconds > 0
            AND newer.progress_seconds < newer.total_seconds * 0.9
            AND (
                newer.updated_at > wh.updated_at
                OR (newer.updated_at = wh.updated_at AND newer.id > wh.id)
            )
      )
    ORDER BY wh.updated_at DESC
    LIMIT 12
");
$stmtContinue->execute(['profile_id' => $profileId]);
$continueWatching = $filterKidsCatalog($stmtContinue->fetchAll());
foreach ($continueWatching as &$cwItem) {
    $cwItem['episodes'] = $episodesByContent[(int)$cwItem['id']] ?? [];
}
unset($cwItem);
$markWatchlist($continueWatching);

// Konten terbaru dan judul tersimpan pada profil aktif.
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$latestSql = "
    SELECT c.id, c.title, UPPER(c.content_type) AS type, c.release_year AS year,
           c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
           COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genre
    FROM contents c
    LEFT JOIN content_genres cg ON cg.content_id = c.id
    LEFT JOIN genres g ON g.id = cg.genre_id
";

if ($searchQuery !== '') {
    $stmtLatest = $pdo->prepare($latestSql . "
        WHERE c.title LIKE :q OR g.name LIKE :q
        GROUP BY c.id
        ORDER BY c.created_at DESC
        LIMIT 10
    ");
    $stmtLatest->execute(['q' => '%' . $searchQuery . '%']);
} else {
    $stmtLatest = $pdo->query($latestSql . "
        GROUP BY c.id
        ORDER BY c.created_at DESC
        LIMIT 10
    ");
}
$newReleases = $filterKidsCatalog($stmtLatest->fetchAll());
foreach ($newReleases as &$newItem) {
    $newItem['episodes'] = $episodesByContent[(int)$newItem['id']] ?? [];
}
unset($newItem);
$markWatchlist($newReleases);

$stmtMyList = $pdo->prepare("
    SELECT c.id, c.title, UPPER(c.content_type) AS type, c.release_year AS year,
           c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
           COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genre
    FROM watchlists wl
    JOIN contents c ON c.id = wl.content_id
    LEFT JOIN content_genres cg ON cg.content_id = c.id
    LEFT JOIN genres g ON g.id = cg.genre_id
    WHERE wl.profile_id = :profile_id
    GROUP BY c.id
    ORDER BY MAX(wl.added_at) DESC
    LIMIT 30
");
$stmtMyList->execute(['profile_id' => $profileId]);
$myList = $filterKidsCatalog($stmtMyList->fetchAll());
foreach ($myList as &$savedItem) {
    $savedItem['episodes'] = $episodesByContent[(int)$savedItem['id']] ?? [];
    $savedItem['in_my_list'] = 1;
}
unset($savedItem);

$heroSlides = [];
if ($searchQuery === '') {
    $heroKidsCondition = $profileIsKids === 1
        ? "AND is_kids = 1 AND age_rating = '13+'"
        : "";
    $stmtHeroSlides = $pdo->query("
        SELECT id, title, 'MOVIE' AS type, release_year AS year,
               age_rating AS rating, is_kids, synopsis,
               backdrop_url AS backdrop, poster_url AS poster
        FROM contents
        WHERE content_type = 'movie'
          {$heroKidsCondition}
        ORDER BY view_count DESC, created_at DESC
        LIMIT 5
    ");
    $heroSlides = $filterKidsCatalog($stmtHeroSlides->fetchAll());
    $markWatchlist($heroSlides);
}
if (empty($heroSlides)) {
    $heroSlides = [[
        'id' => 0,
        'title' => 'Belum Ada Konten',
        'type' => 'MOVIE',
        'year' => date('Y'),
        'rating' => $profileIsKids === 1 ? '13+' : 'Umum',
        'synopsis' => 'Konten akan tampil di sini setelah tersedia.',
        'backdrop' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1600&q=80',
        'poster' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80',
        'in_my_list' => 0,
    ]];
}

// Katalog series yang dapat ditelusuri pengguna.
if ($searchQuery !== '') {
    $stmtSeries = $pdo->prepare("
        SELECT DISTINCT c.id, c.title, c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
               c.release_year AS year, UPPER(c.content_type) AS type,
               COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genre
        FROM contents c
        LEFT JOIN content_genres cg ON cg.content_id = c.id
        LEFT JOIN genres g ON g.id = cg.genre_id
        WHERE c.content_type = 'series' AND (c.title LIKE :q OR g.name LIKE :q)
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ");
    $stmtSeries->execute(['q' => '%' . $searchQuery . '%']);
} else {
    $stmtSeries = $pdo->query("
        SELECT c.id, c.title, c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
               c.release_year AS year, UPPER(c.content_type) AS type,
               COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genre
        FROM contents c
        LEFT JOIN content_genres cg ON cg.content_id = c.id
        LEFT JOIN genres g ON g.id = cg.genre_id
        WHERE c.content_type = 'series'
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ");
}
$seriesCatalog = $filterKidsCatalog($stmtSeries->fetchAll());
foreach ($seriesCatalog as &$srItem) {
    $srItem['episodes'] = $episodesByContent[(int)$srItem['id']] ?? [];
}
unset($srItem);
$markWatchlist($seriesCatalog);

// Katalog film yang dapat ditelusuri pengguna.
if ($searchQuery !== '') {
    $stmtMovies = $pdo->prepare("
        SELECT DISTINCT c.id, c.title, c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
               c.release_year AS year, UPPER(c.content_type) AS type,
               COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genre
        FROM contents c
        LEFT JOIN content_genres cg ON cg.content_id = c.id
        LEFT JOIN genres g ON g.id = cg.genre_id
        WHERE c.content_type = 'movie' AND (c.title LIKE :q OR g.name LIKE :q)
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ");
    $stmtMovies->execute(['q' => '%' . $searchQuery . '%']);
} else {
    $stmtMovies = $pdo->query("
        SELECT c.id, c.title, c.age_rating AS rating, c.is_kids AS is_kids, c.poster_url AS poster, c.synopsis,
               c.release_year AS year, UPPER(c.content_type) AS type,
               COALESCE(GROUP_CONCAT(g.name SEPARATOR ' • '), 'Umum') AS genre
        FROM contents c
        LEFT JOIN content_genres cg ON cg.content_id = c.id
        LEFT JOIN genres g ON g.id = cg.genre_id
        WHERE c.content_type = 'movie'
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ");
}
$moviesCatalog = $filterKidsCatalog($stmtMovies->fetchAll());
foreach ($moviesCatalog as &$movieItem) {
    $movieItem['episodes'] = $episodesByContent[(int)$movieItem['id']] ?? [];
}
unset($movieItem);
$markWatchlist($moviesCatalog);
