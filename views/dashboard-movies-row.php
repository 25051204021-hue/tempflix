<!-- BARIS 4: KATALOG MOVIES -->
    <section id="movies-section" class="row-section">
      <div class="row-header">
        <h2 class="row-title">Katalog Movies</h2>
        <span class="row-sub"><?= count($moviesCatalog) ?> judul</span>
      </div>

      <?php if (empty($moviesCatalog)): ?>
        <p class="row-sub">Belum ada konten movie yang tersedia.</p>
      <?php else: ?>
        <div class="carousel-row">
          <?php foreach ($moviesCatalog as $movieItem): ?>
            <?php $cardItem = $movieItem; ?>
            <article
              class="card catalog-card"
              onclick="openDetailModal(<?= htmlspecialchars(json_encode($movieItem), ENT_QUOTES, 'UTF-8') ?>)"
            >
              <div class="card-poster-wrap">
                <img src="<?= e($movieItem["poster"]) ?>" alt="<?= e($movieItem["title"]) ?>" class="card-poster">
                <?php require __DIR__ . '/dashboard-card-watchlist-button.php'; ?>
              </div>
              <div class="card-body">
                <div class="card-title"><?= e($movieItem["title"]) ?></div>
                <div class="card-meta"><?= e($movieItem["genre"]) ?> • <?= e((string)$movieItem["year"]) ?> • <?= e($movieItem["rating"]) ?></div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

