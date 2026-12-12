<!-- Menampilkan formulir untuk menetapkan kata sandi baru. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMPFLIX — Reset Sandi</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">
    <header class="auth-header">
        <a href="./?nav=login" class="brand">TEMPFLIX</a>
    </header>

    <main class="main-content">
        <div class="auth-card">
            <h1>Reset Sandi</h1>
            <p class="subtitle">Masukkan sandi baru Anda (minimal 8 karakter).</p>

            <?php if ($pesan !== ''): ?>
                <div class="alert <?= $sukses ? 'alert-ok' : 'alert-err' ?>">
                    <?= e($pesan) ?>
                    <?php if ($sukses): ?>
                        <a href="./?nav=login" class="alert-action-link">Masuk sekarang</a>.
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($token_valid): ?>
                <form action="./" method="POST">
                    <?= csrfInput() ?>
                    <input type="hidden" name="token" value="<?= e($token_mentah) ?>">

                    <div class="field-group">
                        <label class="field-label" for="sandi_baru">Sandi Baru</label>
                        <input type="password" id="sandi_baru" name="sandi_baru" class="std-input" required>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="sandi_baru2">Konfirmasi Sandi Baru</label>
                        <input type="password" id="sandi_baru2" name="sandi_baru2" class="std-input" required>
                    </div>

                    <button type="submit" name="simpan_sandi_baru" class="btn-submit">Simpan Sandi Baru</button>
                </form>
            <?php endif; ?>

            <p class="bottom-link"><a href="./?nav=login">&larr; Kembali ke halaman Masuk</a></p>
        </div>
    </main>
</body>
</html>
