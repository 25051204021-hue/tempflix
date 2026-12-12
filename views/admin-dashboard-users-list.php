<!-- MANAJEMEN PENGGUNA -->
        <h2>Manajemen Pengguna</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td><strong><?= e($row['username']) ?></strong></td>
                        <td>
                            <span class="badge <?= $row['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                <?= e($row['role']) ?>
                            </span>
                        </td>
                        <td><?= e($row['created_at'] ?? '-') ?></td>
                        <td>
                            <?php if ((int)$row['id'] !== $admin_id): ?>
                                <form action="" method="POST" class="inline-form">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="target_id" value="<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="role_baru" value="<?= $row['role'] === 'admin' ? 'user' : 'admin' ?>">
                                    <button type="submit" name="ubah_role" class="btn-sm btn-role">
                                        Jadikan <?= $row['role'] === 'admin' ? 'User' : 'Admin' ?>
                                    </button>
                                </form>

                                <form action="" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="target_id" value="<?= (int)$row['id'] ?>">
                                    <button type="submit" name="hapus_user" class="btn-sm btn-del">Hapus</button>
                                </form>
                            <?php else: ?>
                                <span class="meta"><em>(Akun Anda)</em></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>