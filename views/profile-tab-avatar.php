<!-- TAB 1: GANTI AVATAR -->
        <section id="tab-avatar" class="card-section <?= $activeTab === 'avatar' ? 'active' : '' ?>">
            <h2>Avatar Profil</h2>
            <p class="sub">Pilih avatar bawaan atau unggah gambar profil <strong><?= e($activeProfile) ?></strong>.</p>

            <div class="preview-box">
                <?php if ($currentAvatar !== ''): ?>
                    <img id="previewAvatarImg" src="<?= e($currentAvatar) ?>" alt="Avatar" class="preview-img">
                <?php else: ?>
                    <div id="previewAvatarFallback" class="preview-img"><?= e(strtoupper(substr($activeProfile, 0, 1))) ?></div>
                <?php endif; ?>
                <div>
                    <div class="profile-name"><?= e($activeProfile) ?></div>
                    <div class="profile-age">Umur akun: <?= (int)$currentAge ?> tahun</div>
                    <?php if ($currentIsKids): ?>
                        <div class="profile-age">Mode Anak aktif otomatis untuk usia 13 tahun ke bawah.</div>
                    <?php endif; ?>
                </div>
            </div>
            <form action="./" method="POST" enctype="multipart/form-data">
                <?= csrfInput() ?>
                <input type="hidden" name="avatar_preset" id="avatar_preset" value="">

                <div class="field">
                    <label>Pilih Preset Avatar</label>
                    <div class="preset-grid">
                        <?php foreach ($presetAvatars as $label => $src): ?>
                            <button
                                type="button"
                                class="preset-btn <?= $currentAvatar === $src ? 'selected' : '' ?>"
                                data-avatar-preset="<?= e($label) ?>"
                                aria-pressed="<?= $currentAvatar === $src ? 'true' : 'false' ?>"
                            >
                                <img src="<?= e($src) ?>" alt="<?= e($label) ?>">
                                <span><?= e($label) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="field">
                    <label for="avatar_file">Unggah Gambar Profil (JPG, PNG, WEBP, GIF — maks. 5 MB)</label>
                    <input type="file" id="avatar_file" name="avatar_file" accept="image/jpeg,image/png,image/webp,image/gif">
                </div>

                <button type="submit" name="simpan_avatar" class="btn-submit">Simpan Avatar</button>
            </form>
        </section>

        