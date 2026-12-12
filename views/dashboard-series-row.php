<!-- BARIS 3: KATALOG SERIES -->
    <section id="series-section" class="row-section">
      <div class="row-header">
        <h2 class="row-title">Katalog Series</h2>
        <span class="row-sub"><?= count($seriesCatalog) ?> judul</span>
      </div>

      <?php if (empty($seriesCatalog)): ?>
        <p class="row-sub">Belum ada konten series yang tersedia.</p>
      <?php else: ?>
        <div class="carousel-row">
          <?php foreach ($seriesCatalog as $series): ?>
            <?php $cardItem = $series; ?>
            <?php $epCount = count($series['episodes']); ?>
            <article
              class="card catalog-card"
              onclick="openDetailModal(<?= htmlspecialchars(json_encode($series), ENT_QUOTES, 'UTF-8') ?>)"
            >
              <div class="card-poster-wrap">
                <img src="<?= e($series["poster"]) ?>" alt="<?= e($series["title"]) ?>" class="card-poster">
                <?php require __DIR__ . '/dashboard-card-watchlist-button.php'; ?>
              </div>
              <div class="card-body">
                <div class="card-title"><?= e($series["title"]) ?></div>
                <div class="card-meta">
                  <?= e($series["genre"]) ?> • <?= $epCount > 0 ? $epCount . ' Episode' : e((string)$series["year"]) ?> • <?= e($series["rating"]) ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    