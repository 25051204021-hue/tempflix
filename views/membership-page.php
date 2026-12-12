<!-- Menampilkan pilihan membership, formulir pembayaran, dan riwayat transaksi. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Membership — TEMPFLIX</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="assets/css/membership.css">
</head>
<body class="auth-page">
    <header class="auth-header">
        <a href="./" class="brand">TEMPFLIX</a>
        <form action="logout.php" method="POST" class="membership-logout-form">
            <?= csrfInput() ?>
            <button type="submit" class="btn-submit membership-logout-button">Logout</button>
        </form>
    </header>

    <main class="main-content">
        <div class="auth-card membership-card">
            <h1>Aktifkan Membership</h1>
            <p class="membership-intro">
                Halo <strong><?= e($username) ?></strong>, akun user memerlukan membership aktif untuk masuk ke dashboard streaming.
            </p>
            <p class="membership-intro">
                Harga otomatis mengikuti umur akun Anda (<?= e($kelompokHarga) ?>).
            </p>

            <?php if ($pesan !== ''): ?>
                <div class="alert alert-err"><?= e($pesan) ?></div>
            <?php endif; ?>

            <?php if ($midtransConfig === null || $midtransSetupError): ?>
                <div class="alert alert-err">
                    Pembayaran sedang dinonaktifkan sampai konfigurasi Midtrans production dipasang.
                </div>
            <?php endif; ?>

            <form action="./" method="POST">
                <?= csrfInput() ?>

                <?php foreach ($paketList as $key => $pk): ?>
                    <div class="plan-card">
                        <label>
                            <input type="radio" name="paket" value="<?= e($key) ?>" <?= $key === 'basic_30' ? 'checked' : '' ?> required>
                            <div>
                                <strong><?= e($pk['name']) ?></strong>
                                <div class="plan-price">Rp <?= number_format($pk['amount'], 0, ',', '.') ?></div>
                                <div class="plan-description"><?= e($pk['desc']) ?></div>
                            </div>
                        </label>
                    </div>
                <?php endforeach; ?>

                <button type="submit" name="bayar_membership" class="btn-submit"
                    <?= $midtransConfig === null || $midtransSetupError || $snapToken !== null ? 'disabled' : '' ?>>
                    Lanjutkan pembayaran dengan Midtrans
                </button>
            </form>

            <?php if ($snapToken !== null && $midtransConfig !== null): ?>
                <script src="<?= e($midtransConfig['snap_js_url']) ?>"
                    data-client-key="<?= e($midtransConfig['client_key']) ?>"></script>
                <script>
                    window.snap.pay(<?= json_encode($snapToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, {
                        onSuccess: function () {
                            window.location.href = './?payment=checking';
                        },
                        onPending: function () {
                            window.location.href = './?payment=checking';
                        },
                        onError: function () {
                            window.location.href = './?payment=failed';
                        },
                        onClose: function () {
                            window.location.href = './';
                        }
                    });
                </script>
            <?php endif; ?>

            <?php if (!empty($riwayatBayar)): ?>
                <div class="history-box">
                    <strong>Riwayat Transaksi Terakhir</strong>
                    <?php foreach ($riwayatBayar as $trx): ?>
                        <div class="history-item">
                            <div><strong><?= e($trx['order_id']) ?></strong> — <?= e($trx['plan_name']) ?></div>
                            <div>Rp <?= number_format((int)$trx['amount'], 0, ',', '.') ?> • Status: <strong><?= e($trx['status']) ?></strong></div>
                            <?php if (!empty($trx['expires_at'])): ?>
                                <div class="history-expiry">Berlaku s/d: <?= e($trx['expires_at']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
