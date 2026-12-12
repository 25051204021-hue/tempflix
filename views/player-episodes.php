<!-- DAFTAR PILIH EPISODE (KHUSUS SERIES) -->
    <?php if ($content['content_type'] === 'series'): ?>
      <section class="episodes-section">
        <div class="episodes-header">
          <h2>Daftar Episode (<?= count($episodes) ?> Episode)</h2>

          <?php if (count($episodesBySeason) > 1): ?>
            <select id="seasonFilter" class="season-select" onchange="filterSeason(this.value)">
              <?php foreach (array_keys($episodesBySeason) as $sNum): ?>
                <option value="<?= (int)$sNum ?>" <?= ($activeEpisode && (int)$activeEpisode['season_number'] === (int)$sNum) ? 'selected' : '' ?>>
                  Season <?= (int)$sNum ?>
                </option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>
        </div>

        <?php if (empty($episodes)): ?>
          <p class="episode-empty">Belum ada episode yang ditambahkan untuk series ini.</p>
        <?php else: ?>
          <?php foreach ($episodesBySeason as $sNum => $seasonEpisodes): ?>
            <div class="episode-grid season-group" data-season="<?= (int)$sNum ?>">
              <?php foreach ($seasonEpisodes as $ep): ?>
                <?php $isCurrent = ($activeEpisode && (int)$activeEpisode['id'] === (int)$ep['id']); ?>
                <a
                  href="./?nav=player&id=<?= $contentId ?>&episode_id=<?= (int)$ep['id'] ?>"
                  class="episode-card <?= $isCurrent ? 'active' : '' ?>"
                >
                  <div class="ep-card-top">
                    <span>S<?= (int)$ep['season_number'] ?> : E<?= (int)$ep['episode_number'] ?> • <?= (int)$ep['duration_minutes'] ?> mnt</span>
                    <?php if ($isCurrent): ?>
                      <span class="ep-card-status">▶ Diputar</span>
                    <?php endif; ?>
                  </div>
                  <div class="ep-card-title"><?= e($ep['title']) ?></div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    