<!-- TAB 3: GANTI PASSWORD -->
        <section id="tab-password" class="card-section <?= $activeTab === 'password' ? 'active' : '' ?>">
            <h2>Ganti Password</h2>
            <p class="sub">Sandi disimpan dalam bentuk hash terenkripsi sehingga admin tidak dapat melihat sandi Anda.</p>

            <form action="./" method="POST">
                <?= csrfInput() ?>
                <div class="field">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama" required>
                </div>
                <div class="field">
                    <label for="password_baru">Password Baru (minimal 8 karakter)</label>
                    <input type="password" id="password_baru" name="password_baru" required>
                </div>
                <div class="field">
                    <label for="password_baru2">Konfirmasi Password Baru</label>
                    <input type="password" id="password_baru2" name="password_baru2" required>
                </div>
                <button type="submit" name="ubah_password" class="btn-submit">Simpan Password Baru</button>
            </form>
        </section>

        