<!-- Menampilkan formulir pembuatan akun dan pesan validasinya. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMPFLIX — Daftar</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">
    <header class="auth-header">
        <a href="./?nav=login" class="brand">TEMPFLIX</a>
    </header>

    <main class="main-content">
        <div class="auth-card">
            <h1>Daftar Akun</h1>

            <?php if ($pesan !== ''): ?>
                <div class="alert <?= $sukses ? 'alert-ok' : 'alert-err' ?>">
                    <?= $pesan ?>
                    <?php if ($sukses): ?>
                        <a href="./?nav=login" class="alert-action-link">Masuk sekarang</a>.
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form action="./" method="post">
                <?= csrfInput() ?>
                <div class="field-group">
                    <label class="field-label" for="username">Username (minimal 3 karakter)</label>
                    <input type="text" id="username" name="username" class="std-input" value="<?= e($username_input) ?>" required>
                </div>
                <div class="field-group">
                    <label class="field-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="std-input" value="<?= e($email_input) ?>" required>
                </div>
                <div class="field-group">
                    <label class="field-label" for="birth_year">Tahun Lahir (Wajib)</label>
                    <input
                        type="number"
                        id="birth_year"
                        name="birth_year"
                        class="std-input"
                        min="<?= (int)date('Y') - 120 ?>"
                        max="<?= (int)date('Y') - 5 ?>"
                        value="<?= e((string)$birth_year_input) ?>"
                        placeholder="Contoh: 2005"
                        required
                    >
                </div>
                <div class="field-group">
                    <label class="field-label" for="password">Sandi (minimal 8 karakter)</label>
                    <input type="password" id="password" name="password" class="std-input" required>
                </div>
                <div class="field-group">
                    <label class="field-label" for="security_question">Pertanyaan Keamanan (Untuk Reset Sandi)</label>
                    <select id="security_question" name="security_question" class="std-select" required>
                        <option value="" disabled <?= $pertanyaan === '' ? 'selected' : '' ?>>Pilih pertanyaan keamanan</option>
                        <?php foreach ($daftar_pertanyaan as $tanya): ?>
                            <option value="<?= e($tanya) ?>" <?= $pertanyaan === $tanya ? 'selected' : '' ?>><?= e($tanya) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-group">
                    <label class="field-label" for="security_answer">Jawaban Keamanan</label>
                    <input type="text" id="security_answer" name="security_answer" class="std-input" placeholder="Jawaban rahasia Anda" required>
                </div>
                <button type="submit" name="Register" class="btn-submit">Daftar</button>
            </form>

            <p class="bottom-link">Sudah punya akun? <a href="./?nav=login">Masuk di sini</a>.</p>
        </div>
    </main>
</body>
</html>
