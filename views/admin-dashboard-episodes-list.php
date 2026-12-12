<!-- DAFTAR EPISODE SERIES -->
        <h2>Daftar Episode Series</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Series</th>
                        <th>Season / Episode</th>
                        <th>Judul Episode</th>
                        <th>Durasi</th>
                        <th>Sumber Video</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($episodesList)): ?>
                        <tr><td colspan="7" class="meta">Belum ada episode yang ditambahkan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($episodesList as $ep): ?>
                            <tr>
                                <td><?= (int)$ep['id'] ?></td>
                                <td><strong><?= e($ep['series_title']) ?></strong></td>
                                <td><span class="badge badge-user">S<?= (int)$ep['season_number'] ?> : E<?= (int)$ep['episode_number'] ?></span></td>
                                <td><?= e($ep['episode_title']) ?></td>
                                <td><?= (int)$ep['duration_minutes'] ?> menit</td>
                                <td><div class="video-path" title="<?= e($ep['video_url']) ?>"><?= e($ep['video_url']) ?></div></td>
                                <td>
                                    <a href="admin-dashboard.php?edit_episode=<?= (int)$ep['id'] ?>#form-episode" class="btn-sm btn-edit">Edit</a>
                                    <a href="player.php?id=<?= (int)$ep['content_id'] ?>&episode_id=<?= (int)$ep['id'] ?>" class="btn-sm btn-role">Putar</a>
                                    <form action="admin-dashboard.php" method="POST" class="inline-form" onsubmit="return confirm('Hapus episode ini?');">
                                        <?= csrfInput() ?>
                                        <input type="hidden" name="episode_id" value="<?= (int)$ep['id'] ?>">
                                        <button type="submit" name="hapus_episode" class="btn-sm btn-del">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        