<!-- BARIS 1: LANJUTKAN MENONTON -->
    <section id="continue-section" class="row-section">
      <div class="row-header">
        <h2 class="row-title">Lanjutkan Menonton untuk <?= e($activeProfile) ?></h2>
        <span class="row-sub">Berdasarkan riwayat terakhir</span>
      </div>
      <?php if (empty($continueWatching)): ?>
        <p class="row-sub">Belum ada riwayat tontonan untuk akun ini.</p>
      <?php else: ?>
        <div class="carousel-row">
          <?php foreach ($continueWatching as $item): ?>
            <?php $cardItem = $item; ?>
            <article
              class="card continue-card"
              onclick="openDetailModal(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)"
            >
              <div class="card-poster-wrap">
                <img src="<?= e($item["poster"]) ?>" alt="<?= e($item["title"]) ?>" class="card-poster">
                <?php require __DIR__ . '/dashboard-card-watchlist-button.php'; ?>
              </div>
              <div class="card-body">
                <div class="card-title"><?= e($item["title"]) ?></div>
                <div class="card-meta"><?= e($item["episode"]) ?> • <?= e((string)$item["progress"]) ?>%</div>
                <div class="progress-track">
                  <div class="progress-fill" data-progress="<?= (int)$item['progress'] ?>"></div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    