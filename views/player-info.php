<!-- INFO JUDUL & NAVIGASI EPISODE -->
    <div class="info-bar">
      <div>
        <?php if ($activeEpisode): ?>
          <div class="episode-badge-active">
            SEDANG DIPUTAR • SEASON <?= (int)$activeEpisode['season_number'] ?> EPISODE <?= (int)$activeEpisode['episode_number'] ?>
          </div>
          <h1 class="content-heading">
            <?= e($content['title']) ?> — <?= e($activeEpisode['title']) ?>
          </h1>
        <?php else: ?>
          <h1 class="content-heading"><?= e($content['title']) ?></h1>
        <?php endif; ?>

        <div class="meta-line">
          <?= e(strtoupper($content['content_type'])) ?> •
          <?= e((string)$content['release_year']) ?> •
          Rating <?= e($content['age_rating']) ?>
          <?php if ($activeEpisode): ?>
            • <?= (int)$activeEpisode['duration_minutes'] ?> menit
          <?php elseif (!empty($content['duration_minutes'])): ?>
            • <?= (int)$content['duration_minutes'] ?> menit
          <?php endif; ?>
        </div>

        <div class="player-genres" aria-label="Genre">
          <?php foreach (array_filter(array_map('trim', explode(' • ', (string)$content['genres_text']))) as $genreName): ?>
            <span class="player-genre-tag"><?= e($genreName) ?></span>
          <?php endforeach; ?>
        </div>

        <p class="synopsis-text"><?= e($content['synopsis']) ?></p>
        <div class="player-content-actions">
          <button
            type="button"
            class="watchlist-player-btn"
            id="playerWatchlistToggle"
            data-saved="<?= $isInMyList ? 'true' : 'false' ?>"
            aria-pressed="<?= $isInMyList ? 'true' : 'false' ?>"
            aria-label="<?= $isInMyList ? 'Hapus dari My List' : 'Tambahkan ke My List' ?>"
          >
            <svg class="watchlist-player-icon" aria-hidden="true" viewBox="0 0 24 24">
              <path d="M6 3.5h12a1 1 0 0 1 1 1v16l-7-4.5-7 4.5v-16a1 1 0 0 1 1-1z" />
            </svg>
          </button>
          <p id="playerWatchlistFeedback" class="watchlist-player-feedback" role="alert" aria-live="assertive" hidden></p>
        </div>
      </div>

      <?php if ($content['content_type'] === 'series' && !empty($episodes)): ?>
        <div class="ep-nav-buttons">
          <a
            href="<?= $prevEpisode ? './?nav=player&id=' . $contentId . '&episode_id=' . (int)$prevEpisode['id'] : '#' ?>"
            class="nav-ep-btn <?= $prevEpisode ? '' : 'disabled' ?>"
          >
            &laquo; Episode Sebelumnya
          </a>
          <a
            href="<?= $nextEpisode ? './?nav=player&id=' . $contentId . '&episode_id=' . (int)$nextEpisode['id'] : '#' ?>"
            class="nav-ep-btn next <?= $nextEpisode ? '' : 'disabled' ?>"
          >
            Episode Berikutnya &raquo;
          </a>
        </div>
      <?php endif; ?>
    </div>

    