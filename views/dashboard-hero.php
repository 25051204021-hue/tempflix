<!-- HERO BANNER TRENDING -->
<section
  class="hero hero-carousel"
  id="heroCarousel"
  aria-label="Judul sedang tren"
  data-autoplay="<?= count($heroSlides) > 1 ? '5000' : '0' ?>"
>
  <?php foreach ($heroSlides as $slideIndex => $slide): ?>
    <div class="hero-slide<?= $slideIndex === 0 ? ' active' : '' ?>" aria-hidden="<?= $slideIndex === 0 ? 'false' : 'true' ?>">
      <img class="hero-backdrop" src="<?= e($slide['backdrop'] ?? $slide['poster'] ?? '') ?>" alt="" aria-hidden="true">
      <div class="hero-poster-frame">
        <img class="hero-feature-poster" src="<?= e($slide['poster'] ?? '') ?>" alt="Poster <?= e($slide['title']) ?>">
      </div>
      <div class="hero-content">
        <span class="hero-badge"><?= $searchQuery === '' ? 'PALING BANYAK DITONTON' : 'TEMPFLIX ORIGINAL' ?></span>
        <h1 class="hero-title"><?= e($slide['title']) ?></h1>
        <div class="hero-meta">
          <span><?= e($slide['type']) ?></span>
          <span><?= e((string)$slide['year']) ?></span>
          <span class="rating-tag"><?= e($slide['rating']) ?></span>
        </div>
        <p class="hero-synopsis"><?= e($slide['synopsis']) ?></p>
        <div class="btn-group">
          <button
            type="button"
            class="btn btn-primary"
            onclick="openDetailModal(<?= htmlspecialchars(json_encode($slide), ENT_QUOTES, 'UTF-8') ?>)"
          >
            ▶ Putar
          </button>
          <button
            type="button"
            class="btn btn-secondary"
            onclick="openDetailModal(<?= htmlspecialchars(json_encode($slide), ENT_QUOTES, 'UTF-8') ?>)"
          >
            ℹ Info Lengkap
          </button>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if (count($heroSlides) > 1): ?>
    <button type="button" class="hero-carousel-arrow previous" data-hero-step="-1" aria-label="Judul sebelumnya">&lsaquo;</button>
    <button type="button" class="hero-carousel-arrow next" data-hero-step="1" aria-label="Judul berikutnya">&rsaquo;</button>
    <div class="hero-carousel-dots" aria-label="Pilih judul">
      <?php foreach ($heroSlides as $slideIndex => $_slide): ?>
        <button
          type="button"
          class="hero-carousel-dot<?= $slideIndex === 0 ? ' active' : '' ?>"
          data-hero-index="<?= (int)$slideIndex ?>"
          aria-label="Tampilkan judul <?= (int)$slideIndex + 1 ?>"
          aria-pressed="<?= $slideIndex === 0 ? 'true' : 'false' ?>"
        ></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
