<!-- Menampilkan deretan judul yang paling baru ditambahkan. -->
<section id="latest-section" class="row-section">
  <div class="row-header">
    <h2 class="row-title">
      <?= $searchQuery !== '' ? 'Hasil Pencarian: "' . e($searchQuery) . '"' : 'Film/Series Terbaru' ?>
    </h2>
    <span class="row-sub"><?= count($newReleases) ?> judul</span>
    <?php if ($searchQuery !== ''): ?>
      <a href="./?nav=dashboard" class="row-sub">Reset pencarian</a>
    <?php endif; ?>
  </div>

  <?php if (empty($newReleases)): ?>
    <p class="row-sub">Belum ada film atau series yang ditambahkan.</p>
  <?php else: ?>
    <div class="carousel-row">
      <?php foreach ($newReleases as $item): ?>
        <?php $cardItem = $item; ?>
        <article
          class="card catalog-card"
          onclick="openDetailModal(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)"
        >
          <div class="card-poster-wrap">
            <img src="<?= e($item['poster']) ?>" alt="<?= e($item['title']) ?>" class="card-poster">
            <?php require __DIR__ . '/dashboard-card-watchlist-button.php'; ?>
          </div>
          <div class="card-body">
            <div class="card-title"><?= e($item['title']) ?></div>
            <div class="card-meta"><?= e($item['type']) ?> • <?= e((string)$item['year']) ?> • <?= e($item['rating']) ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
