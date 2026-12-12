<!-- DAFTAR VIDEO & KONTEN -->
        <h2>Daftar Video &amp; Konten</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Tipe &amp; Tahun</th>
                        <th>Sumber Video</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contentsList)): ?>
                        <tr><td colspan="7" class="meta">Belum ada data video/konten.</td></tr>
                    <?php else: ?>
                        <?php foreach ($contentsList as $c): ?>
                            <tr>
                                <td><?= (int)$c['id'] ?></td>
                                <td><strong><?= e($c['title']) ?></strong></td>
                                <td><?= e($c['genres_text']) ?></td>
                                <td><?= e(strtoupper($c['content_type'])) ?> • <?= e((string)$c['release_year']) ?></td>
                                <td><div class="video-path" title="<?= e($c['video_url']) ?>"><?= e($c['video_url'] !== '' ? $c['video_url'] : '-') ?></div></td>
                                <td>
                                    <?php if (!empty($c['is_kids'])): ?>
                                        <span class="badge badge-tag">Konten Anak</span>
                                    <?php endif; ?>
                                    <span class="badge badge-tag"><?= e((string)$c['age_rating']) ?></span>
                                    <?php if (!empty($c['is_featured'])): ?>
                                        <span class="badge badge-admin">Hero</span>
                                    <?php endif; ?>
                                    <?php if (!empty($c['is_trending'])): ?>
                                        <span class="badge badge-user">Trending</span>
                                    <?php endif; ?>
                                    <?php if (empty($c['is_featured']) && empty($c['is_trending'])): ?>
                                        <span class="badge badge-tag">Catalog</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="admin-dashboard.php?edit_video=<?= (int)$c['id'] ?>#form-video" class="btn-sm btn-edit">Edit</a>
                                    <a href="player.php?id=<?= (int)$c['id'] ?>" class="btn-sm btn-role">Putar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        