<!-- FORM TAMBAH / EDIT VIDEO, KONTEN & GENRE -->
        <section class="card-panel" id="form-video">
            <h2><?= $editingContent ? 'Edit Video, Konten &amp; Genre #' . (int)$editingContent['id'] : 'Tambah Video, Konten &amp; Genre Baru' ?></h2>
            <form action="admin-dashboard.php" method="POST" enctype="multipart/form-data">
                <?= csrfInput() ?>
                <input type="hidden" name="content_id" value="<?= (int)($editingContent['id'] ?? 0) ?>">

                <div class="form-grid">
                    <div class="field">
                        <label for="title">Judul Film / Series *</label>
                        <input type="text" id="title" name="title" value="<?= e($editingContent['title'] ?? '') ?>" required>
                    </div>

                    <div class="field">
                        <label for="slug">Slug (opsional)</label>
                        <input type="text" id="slug" name="slug" value="<?= e($editingContent['slug'] ?? '') ?>" placeholder="contoh: midnight-signal">
                    </div>

                    <div class="field">
                        <label for="content_type">Tipe Konten</label>
                        <select id="content_type" name="content_type">
                            <option value="movie" <?= (($editingContent['content_type'] ?? 'movie') === 'movie') ? 'selected' : '' ?>>Movie</option>
                            <option value="series" <?= (($editingContent['content_type'] ?? '') === 'series') ? 'selected' : '' ?>>Series</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="release_year">Tahun Rilis</label>
                        <input type="number" id="release_year" name="release_year" value="<?= e((string)($editingContent['release_year'] ?? date('Y'))) ?>" min="1900" max="2099">
                    </div>

                    <div class="field">
                        <label for="age_rating">Rating Usia</label>
                        <select id="age_rating" name="age_rating" required>
                            <option value="13+" <?= (($editingContent['age_rating'] ?? '13+') === '13+') ? 'selected' : '' ?>>13+</option>
                            <option value="18+" <?= (($editingContent['age_rating'] ?? '') === '18+') ? 'selected' : '' ?>>18+</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>
                            <input type="checkbox" name="is_kids" value="1" <?= !empty($editingContent['is_kids']) ? 'checked' : '' ?>>
                            Konten Anak
                        </label>
                    </div>

                    <div class="field">
                        <label for="video_file">Video Film (MP4 / WebM / OGG)</label>
                        <input type="file" id="video_file" name="video_file" accept=".mp4,.webm,.ogg,video/*">
                    </div>
                    <input type="hidden" id="duration_minutes" name="duration_minutes" value="<?= e((string)($editingContent['duration_minutes'] ?? '')) ?>">

                    <div class="field">
                        <label for="video_file_360p">Video 360p (opsional)</label>
                        <input type="file" id="video_file_360p" name="video_file_360p" accept=".mp4,.webm,.ogg,video/*">
                    </div>

                    <div class="field">
                        <label for="video_file_720p">Video 720p (opsional)</label>
                        <input type="file" id="video_file_720p" name="video_file_720p" accept=".mp4,.webm,.ogg,video/*">
                    </div>

                    <div class="field">
                        <label for="video_file_1080p">Video 1080p (opsional)</label>
                        <input type="file" id="video_file_1080p" name="video_file_1080p" accept=".mp4,.webm,.ogg,video/*">
                    </div>

                    <div class="field">
                        <label for="poster_file">Poster (opsional, maks. 5 MB)</label>
                        <input type="file" id="poster_file" name="poster_file" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif">
                    </div>

                    <div class="field">
                        <label for="backdrop_file">Backdrop / Hero (opsional, maks. 5 MB)</label>
                        <input type="file" id="backdrop_file" name="backdrop_file" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif">
                    </div>

                    <div class="field full">
                        <label>Genre (boleh pilih lebih dari satu)</label>
                        <div class="genre-box">
                            <?php foreach ($allGenres as $g): ?>
                                <?php $gid = (int)$g['id']; ?>
                                <label class="genre-chip">
                                    <input
                                        type="checkbox"
                                        name="genres[]"
                                        value="<?= $gid ?>"
                                        <?= in_array($gid, $activeGenreIds, true) ? 'checked' : '' ?>
                                    >
                                    <span><?= e($g['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="field full">
                        <label for="synopsis">Sinopsis *</label>
                        <textarea id="synopsis" name="synopsis" required><?= e($editingContent['synopsis'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="check-row">
                    <label>
                        <input type="checkbox" name="is_featured" value="1" <?= !empty($editingContent['is_featured']) ? 'checked' : '' ?>>
                        Tampilkan di Hero Banner
                    </label>
                    <label>
                        <input type="checkbox" name="is_trending" value="1" <?= !empty($editingContent['is_trending']) ? 'checked' : '' ?>>
                        Tampilkan di Sedang Tren
                    </label>
                </div>

                <button type="submit" name="simpan_konten" class="btn-primary">
                    <?= $editingContent ? 'Simpan Perubahan' : '+ Tambah Video & Genre' ?>
                </button>
                <?php if ($editingContent): ?>
                    <a href="admin-dashboard.php" class="btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </section>

        <script>
        (() => {
            const videoInput = document.getElementById('video_file');
            const durationInput = document.getElementById('duration_minutes');
            const form = videoInput ? videoInput.closest('form') : null;
            if (!videoInput || !durationInput || !form) return;

            const savedDuration = durationInput.value;
            videoInput.addEventListener('change', () => {
                const file = videoInput.files && videoInput.files[0];
                if (!file) {
                    durationInput.value = savedDuration;
                    return;
                }

                durationInput.value = '';
                const video = document.createElement('video');
                const objectUrl = URL.createObjectURL(file);
                const releaseUrl = () => URL.revokeObjectURL(objectUrl);

                video.preload = 'metadata';
                video.addEventListener('loadedmetadata', () => {
                    if (Number.isFinite(video.duration) && video.duration > 0) {
                        durationInput.value = String(Math.max(1, Math.ceil(video.duration / 60)));
                    }
                    releaseUrl();
                }, { once: true });
                video.addEventListener('error', releaseUrl, { once: true });
                video.src = objectUrl;
            });

            form.addEventListener('submit', (event) => {
                if (videoInput.files && videoInput.files.length > 0 && durationInput.value === '') {
                    event.preventDefault();
                    alert('Durasi video belum terbaca. Pilih video yang dapat diputar di browser, lalu coba lagi.');
                }
            });
        })();
        </script>
        