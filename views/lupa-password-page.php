<!-- Merangkai tahapan verifikasi pada halaman lupa kata sandi. -->
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMPFLIX — Lupa Sandi</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">
    <header class="auth-header">
        <a href="./?nav=login" class="brand">TEMPFLIX</a>
        <a href="./?nav=login" class="btn-nav">Masuk</a>
    </header>

    <main class="main-content">
        <div class="auth-card">
            <h1>Lupa Sandi</h1>
            <p class="subtitle">Verifikasi jawaban keamanan dan kode yang dikirim ke email terdaftar.</p>

            <?php if ($pesan !== ''): ?>
                <div class="alert <?= $sukses ? 'alert-ok' : 'alert-err' ?>">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <?php if ($link_reset !== ''): ?>
                <?php require __DIR__ . '/lupa-password-token.php'; ?>
            <?php elseif ($step === 1): ?>
                <?php require __DIR__ . '/lupa-password-step1.php'; ?>
            <?php elseif ($step === 2 && $user_found): ?>
                <?php require __DIR__ . '/lupa-password-step2.php'; ?>
            <?php elseif ($step === 3 && $user_found): ?>
                <?php require __DIR__ . '/lupa-password-step3.php'; ?>
            <?php endif; ?>

            <p class="bottom-link"><a href="./?nav=login">&larr; Kembali ke halaman Masuk</a></p>
        </div>
    </main>
</body>
</html>
