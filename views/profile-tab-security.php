<!-- TAB 4: PERTANYAAN PEMULIHAN (LUPA SANDI) -->
        <section id="tab-keamanan" class="card-section <?= $activeTab === 'keamanan' ? 'active' : '' ?>">
            <h2>Pertanyaan Pemulihan Akun</h2>
            <p class="sub">Digunakan untuk memverifikasi identitas Anda jika suatu saat lupa sandi.</p>

            <form action="./" method="POST">
                <?= csrfInput() ?>
                <div class="field">
                    <label for="security_question">Pilih Pertanyaan Keamanan</label>
                    <select id="security_question" name="security_question">
                        <?php foreach ($daftar_pertanyaan as $tanya): ?>
                            <option value="<?= e($tanya) ?>" <?= (($userInfo['security_question'] ?? '') === $tanya) ? 'selected' : '' ?>>
                                <?= e($tanya) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="security_answer">Jawaban Keamanan Baru</label>
                    <input type="text" id="security_answer" name="security_answer" placeholder="Jawaban rahasia Anda" required>
                </div>
                <div class="field">
                    <label for="password_verif">Konfirmasi dengan Password Saat Ini</label>
                    <input type="password" id="password_verif" name="password_verif" required>
                </div>
                <button type="submit" name="ubah_keamanan" class="btn-submit">Simpan Pertanyaan Keamanan</button>
            </form>
        </section>
    </main>

    <script src="assets/js/profile.js?v=2"></script>
</body>
</html>