<!-- Membuka struktur HTML dan memuat aset awal halaman admin. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMPFLIX — Panel Admin</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-page">
    <header class="topbar-simple">
        <a href="./?nav=dashboard" class="brand">TEMPFLIX</a>
        <div class="nav-actions">
            <a href="./?nav=dashboard" class="btn-nav">Dashboard User</a>
            <form action="logout.php" method="POST" class="logout-form-inline">
                <?= csrfInput() ?>
                <button type="submit" class="btn-nav btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <div class="top-bar">
            <h1>Panel Admin</h1>
            <div class="meta">Login sebagai <strong><?= e($_SESSION['username']) ?></strong></div>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= $sukses ? 'alert-ok' : 'alert-err' ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        