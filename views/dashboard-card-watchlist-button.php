<?php
$cardIsSaved = !empty($cardItem['in_my_list']);
$cardIsSeries = strtoupper((string)($cardItem['type'] ?? '')) === 'SERIES';
$cardEpisodeCount = count($cardItem['episodes'] ?? []);
$cardWatchlistLabel = $cardIsSaved ? 'Hapus dari My List' : 'Tambahkan ke My List';
?>
<?php if ($cardIsSeries && $cardEpisodeCount > 0): ?>
  <span class="card-episode-count"><?= $cardEpisodeCount ?> EP</span>
<?php endif; ?>
<button
  type="button"
  class="card-watchlist-button<?= $cardIsSaved ? ' saved' : '' ?><?= $cardIsSeries ? ' series-card-watchlist-button' : '' ?>"
  data-content-id="<?= (int)$cardItem['id'] ?>"
  data-saved="<?= $cardIsSaved ? 'true' : 'false' ?>"
  aria-label="<?= e($cardWatchlistLabel) ?>"
  title="<?= e($cardWatchlistLabel) ?>"
>
  <span aria-hidden="true"><?= $cardIsSaved ? '✓' : '+' ?></span>
</button>
<span class="card-watchlist-feedback" role="status" aria-live="polite"></span>
