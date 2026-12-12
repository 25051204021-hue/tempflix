<!-- Menampilkan formulir identitas akun untuk memulai pemulihan kata sandi. -->
<form action="./" method="POST">
    <?= csrfInput() ?>
    <div class="field-group">
        <label class="field-label" for="username">Username Akun</label>
        <input type="text" id="username" name="username" class="std-input" placeholder="Contoh: user1" required>
    </div>
    <button type="submit" name="cek_akun" class="btn-submit">Lanjutkan</button>
</form>
