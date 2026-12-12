<!-- Menampilkan formulir login beserta pesan dan elemen pendukungnya. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMPFLIX — Masuk</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css?v=3">
</head>
<body class="login-bg">
    <div class="backdrop-wrap" aria-hidden="true">
        <img class="login-backdrop-image" src="assets/backdrops/login-collage.png" alt="">
    </div>
    <div class="backdrop-overlay"></div>

    <div class="page-container">
        <header class="auth-header">
            <a href="./?nav=login" class="brand">TEMPFLIX</a>
        </header>

        <main class="main-content">
            <div class="auth-card">
                <h1>Masuk</h1>

                <?php if ($error !== ''): ?>
                    <div class="alert-warn"><?= e($error) ?></div>
                <?php endif; ?>

                <form action="./" method="post" novalidate>
                    <?= csrfInput() ?>

                    <div class="field-group">
                        <input
                            type="text"
                            name="identifier"
                            id="identifier"
                            class="floating-input"
                            placeholder=" "
                            value="<?= e($login_identifier) ?>"
                            required
                            autocomplete="username"
                        >
                        <label for="identifier" class="floating-label">Username atau email</label>
                    </div>

                    <div class="field-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="floating-input has-toggle"
                            placeholder=" "
                            required
                            autocomplete="current-password"
                        >
                        <label for="password" class="floating-label">Sandi</label>
                        <button type="button" class="toggle-pass" id="togglePass">Lihat</button>
                    </div>

                    <button type="submit" name="login" class="btn-submit">Masuk</button>

                    <div class="form-meta">
                        <label class="remember-wrap">
                            <input type="checkbox" name="ingat_saya" value="1">
                            <span>Ingat saya</span>
                        </label>
                        <a href="./?nav=lupa-password" class="link-muted">Lupa sandi?</a>
                    </div>
                </form>

                <div class="signup-box">
                    Baru di TEMPFLIX? <a href="./?nav=register">Daftar sekarang</a>.
                </div>

            </div>
        </main>

    </div>

    <script src="assets/js/login.js"></script>
</body>
</html>
