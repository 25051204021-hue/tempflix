<!-- Menampilkan formulir kode verifikasi untuk pemulihan kata sandi. -->
<form action="./" method="POST">
    <?= csrfInput() ?>
    <input type="hidden" name="user_id" value="<?= (int)$user_found['id'] ?>">
    <div class="field-group">
        <label class="field-label" for="verification_code">Kode Verifikasi Email</label>
        <input
            type="text"
            id="verification_code"
            name="verification_code"
            class="std-input"
            inputmode="numeric"
            pattern="[0-9]{6}"
            maxlength="6"
            autocomplete="one-time-code"
            required
        >
    </div>
    <button type="submit" name="verifikasi_kode" class="btn-submit">Verifikasi Kode</button>
</form>
