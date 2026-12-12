<!-- KOMENTAR -->
    <section class="comments-section">
      <h2>Komentar (<?= count($commentsList) ?>)</h2>
      <?php if ($pesanKomentar !== ''): ?>
        <p class="comment-error"><?= e($pesanKomentar) ?></p>
      <?php endif; ?>

      <form action="" method="POST" class="comment-form">
        <?= csrfInput() ?>
        <input type="text" name="comment_text" placeholder="Tulis komentar Anda..." required>
        <button type="submit" name="kirim_komentar">Kirim</button>
      </form>

      <?php if (empty($commentsList)): ?>
        <p class="comment-empty">Belum ada komentar untuk tayangan ini.</p>
      <?php else: ?>
        <?php foreach ($commentsList as $cm): ?>
          <div class="comment-item">
            <div class="comment-author">
              <?= e($cm['author']) ?>
              <span><?= e($cm['created_at']) ?></span>
            </div>
            <div><?= e($cm['comment_text']) ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>

  <script src="assets/js/player.js?v=5"></script>
</body>
</html>
