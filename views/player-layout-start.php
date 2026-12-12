<!-- Membuka struktur HTML pemutar dan memuat konfigurasi halaman video. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
  
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?= e($content['title']) ?>
    <?= $activeEpisode ? ' — S' . (int)$activeEpisode['season_number'] . ':E' . (int)$activeEpisode['episode_number'] : '' ?>
    | TEMPFLIX
  </title>
  <link rel="stylesheet" href="assets/css/global.css">
  <link rel="stylesheet" href="assets/css/player.css?v=4">
</head>
<body
  data-content-id="<?= (int)$contentId ?>"
  data-episode-id="<?= $activeEpisode ? (int)$activeEpisode['id'] : '' ?>"
  data-resume-seconds="<?= (int)$resumeSeconds ?>"
  data-csrf-token="<?= e(csrfToken()) ?>"
  data-next-url="<?= e($nextEpisode ? './?nav=player&id=' . $contentId . '&episode_id=' . (int)$nextEpisode['id'] : '') ?>"
  data-video-sources="<?= e(json_encode($videoSources, JSON_UNESCAPED_SLASHES)) ?>"
>

  <header class="player-topbar">
    <a href="./?nav=dashboard" class="back-btn">&larr; Kembali ke Dashboard</a>
    <a href="./?nav=dashboard" class="brand-logo player-brand">TEMPFLIX</a>
  </header>

  <main class="player-wrapper">
    