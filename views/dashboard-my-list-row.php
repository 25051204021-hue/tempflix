<!-- Menampilkan judul yang disimpan pengguna dalam My List. -->
<section id="my-list-section" class="row-section">
  <div class="row-header">
    <h2 class="row-title">My List</h2>
    <span class="row-sub"><?= count($myList) ?> judul tersimpan</span>
  </div>

  <?php if (empty($myList)): ?>
    <p class="row-sub">Daftar masih kosong. Simpan film atau series melalui tombol “My List” pada detail judul.</p>
  <?php else: ?>
    <div class="carousel-row">
      <?php foreach ($myList as $item): ?>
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
