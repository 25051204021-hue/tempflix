<!-- TAB 2: GANTI USERNAME -->
        <section id="tab-username" class="card-section <?= $activeTab === 'username' ? 'active' : '' ?>">
            <h2>Ganti Username</h2>
            <p class="sub">Username Anda saat ini: <strong><?= e($activeProfile) ?></strong></p>

            <form action="./" method="POST">
                <?= csrfInput() ?>
                <div class="field">
                    <label for="username_baru">Username Baru (minimal 3 karakter)</label>
                    <input
                        type="text"
                        id="username_baru"
                        name="username_baru"
                        value="<?= e($calonUsername) ?>"
                        placeholder="Masukkan username baru"
                        required
                    >
                </div>
                <div class="btn-row">
                    <button type="submit" name="cek_username" class="btn-secondary-action">Cek Ketersediaan</button>
                    <?php if ($usernameTersedia): ?>
                        <button type="submit" name="ganti_username" class="btn-submit">Simpan Username</button>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        