<!-- FORM TAMBAH / EDIT EPISODE PADA SERIES -->
        <section class="card-panel" id="form-episode">
            <h2><?= $editingEpisode ? 'Edit Episode #' . (int)$editingEpisode['id'] : 'Tambah Episode ke Series' ?></h2>
            <?php if (empty($seriesOptions)): ?>
                <p class="meta">Belum ada konten bertipe <strong>Series</strong>. Buat konten baru dengan tipe <em>Series</em> terlebih dahulu di form atas.</p>
            <?php else: ?>
                <form action="admin-dashboard.php" method="POST" enctype="multipart/form-data">
                    <?= csrfInput() ?>
                    <input type="hidden" name="episode_id" value="<?= (int)($editingEpisode['id'] ?? 0) ?>">

                    <div class="form-grid">
                        <div class="field">
                            <label for="series_content_id">Pilih Series *</label>
                            <select id="series_content_id" name="series_content_id" required>
                                <option value="">-- Pilih Judul Series --</option>
                                <?php $selectedSeriesId = (int)($editingEpisode['content_id'] ?? 0); ?>
                                <?php foreach ($seriesOptions as $s): ?>
                                    <option value="<?= (int)$s['id'] ?>" <?= ($selectedSeriesId === (int)$s['id']) ? 'selected' : '' ?>>
                                        <?= e($s['title']) ?> (<?= e((string)$s['release_year']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label for="episode_title">Judul Episode *</label>
                            <input type="text" id="episode_title" name="episode_title" value="<?= e($editingEpisode['title'] ?? '') ?>" placeholder="Contoh: Days Gone Bye" required>
                        </div>

                        <div class="field">
                            <label for="season_number">Season Ke- *</label>
                            <input type="number" id="season_number" name="season_number" value="<?= e((string)($editingEpisode['season_number'] ?? 1)) ?>" min="1" required>
                        </div>

                        <div class="field">
                            <label for="episode_number">Episode Ke- *</label>
                            <input type="number" id="episode_number" name="episode_number" value="<?= e((string)($editingEpisode['episode_number'] ?? 1)) ?>" min="1" required>
                        </div>

                        <div class="field">
                            <label for="episode_duration">Durasi (menit) *</label>
                            <input type="number" id="episode_duration" name="episode_duration" value="<?= e((string)($editingEpisode['duration_minutes'] ?? 45)) ?>" min="1" required>
                        </div>

                        <div class="field">
                            <label for="episode_video_url">Path file lokal video episode</label>
                            <input type="text" id="episode_video_url" name="episode_video_url" value="<?= e($editingEpisode['video_url'] ?? '') ?>" placeholder="Videos/series-s01e01.mp4">
                        </div>

                        <div class="field full">
                            <label for="episode_video_file">Atau Upload File Video Episode (.mp4 / .webm / .ogg)</label>
                            <input type="file" id="episode_video_file" name="episode_video_file" accept=".mp4,.webm,.ogg,video/*">
                        </div>

                        <div class="field">
                            <label for="episode_video_url_360p">Path file lokal video 360p (opsional)</label>
                            <input type="text" id="episode_video_url_360p" name="episode_video_url_360p" value="<?= e($editingEpisode['video_url_360p'] ?? '') ?>" placeholder="Videos/episode-360p.mp4">
                        </div>

                        <div class="field">
                            <label for="episode_video_url_720p">Path file lokal video 720p (opsional)</label>
                            <input type="text" id="episode_video_url_720p" name="episode_video_url_720p" value="<?= e($editingEpisode['video_url_720p'] ?? '') ?>" placeholder="Videos/episode-720p.mp4">
                        </div>

                        <div class="field">
                            <label for="episode_video_url_1080p">Path file lokal video 1080p (opsional)</label>
                            <input type="text" id="episode_video_url_1080p" name="episode_video_url_1080p" value="<?= e($editingEpisode['video_url_1080p'] ?? '') ?>" placeholder="Videos/episode-1080p.mp4">
                        </div>

                        <p class="field full">Unggah video atau masukkan path file lokal di folder Videos/. URL eksternal tidak didukung agar akses video tetap terlindungi.</p>
                    </div>

                    <button type="submit" name="simpan_episode" class="btn-primary">
                        <?= $editingEpisode ? 'Simpan Perubahan Episode' : '+ Tambah Episode' ?>
                    </button>
                    <?php if ($editingEpisode): ?>
                        <a href="admin-dashboard.php" class="btn-secondary">Batal Edit Episode</a>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </section>

        