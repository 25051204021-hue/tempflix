<!-- Menampilkan verifikasi pertanyaan keamanan pada pemulihan kata sandi. -->
<form action="./" method="POST">
    <?= csrfInput() ?>
    <input type="hidden" name="user_id" value="<?= (int)$user_found['id'] ?>">
    <div class="field-group">
        <label class="field-label">
            Pertanyaan Keamanan untuk <strong><?= e($user_found['username']) ?></strong>:
        </label>
        <div class="question-box"><?= e($user_found['security_question']) ?></div>
    </div>
    <div class="field-group">
        <label class="field-label" for="security_answer">Jawaban Keamanan Anda</label>
        <input type="text" id="security_answer" name="security_answer" class="std-input"
               placeholder="Masukkan jawaban Anda" required>
    </div>
    <button type="submit" name="verifikasi_jawaban" class="btn-submit">
        Verifikasi &amp; Kirim Kode Email
    </button>
</form>
