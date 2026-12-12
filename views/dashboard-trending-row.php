<!-- BARIS 2: TRENDING / HASIL PENCARIAN -->
    <section id="trending-section" class="row-section">
      <div class="row-header">
        <h2 class="row-title">
          <?= $searchQuery !== '' ? 'Hasil Pencarian: "' . e($searchQuery) . '"' : 'Sedang Tren Sekarang' ?>
        </h2>
        <?php if ($searchQuery !== ''): ?>
          <a href="dashboard.php" class="row-sub">Reset pencarian</a>
        <?php endif; ?>
      </div>

      <?php if (empty($filteredTrending)): ?>
        <p class="row-sub">Tidak ada judul yang cocok dengan kata kunci "<?= e($searchQuery) ?>".</p>
      <?php else: ?>
        <div class="carousel-row<?= $searchQuery === '' ? ' trending-carousel-row' : '' ?>">
          <?php $trendingRank = 1; ?>
          <?php foreach ($filteredTrending as $movie): ?>
            <?php $cardItem = $movie; ?>
            <article
              class="card<?= $searchQuery === '' ? ' trending-card' : '' ?>"
              onclick="openDetailModal(<?= htmlspecialchars(json_encode($movie), ENT_QUOTES, 'UTF-8') ?>)"
            >
              <div class="card-poster-wrap<?= $searchQuery === '' ? ' trending-poster-wrap' : '' ?>">
                <img src="<?= e($movie["poster"]) ?>" alt="<?= e($movie["title"]) ?>" class="card-poster">
                <?php require __DIR__ . '/dashboard-card-watchlist-button.php'; ?>
                <?php if ($searchQuery === ''): ?>
                  <span class="trending-rank" aria-hidden="true"><?= $trendingRank++ ?></span>
                <?php endif; ?>
              </div>
              <div class="card-body">
                <div class="card-title"><?= e($movie["title"]) ?></div>
                <div class="card-meta">
                  <?= e($movie["genre"]) ?> • <?= e($movie["rating"]) ?>
                  <?php if ($searchQuery === ''): ?>
                    • <?= number_format((int)$movie['view_count'], 0, ',', '.') ?> tontonan
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    