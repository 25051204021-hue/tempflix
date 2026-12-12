<!-- Membuka struktur HTML pengaturan profil dan memuat aset halaman. -->

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMPFLIX — Pengaturan Profil &amp; Akun</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body class="profile-page">
    <header class="topbar-simple">
        <a href="./?nav=dashboard" class="brand">TEMPFLIX</a>
        <div class="nav-actions">
            <a href="./?nav=dashboard" class="btn-nav">&larr; Kembali ke Dashboard</a>
            <form action="logout.php" method="POST" class="logout-form-inline">
                <?= csrfInput() ?>
                <button type="submit" class="btn-nav btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="profile-container">
        <div class="page-heading">
            <h1>Pengaturan Profil &amp; Akun</h1>
            <p>Kelola avatar, username, sandi, dan pertanyaan pemulihan akun dalam satu halaman terpadu.</p>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= $sukses ? 'alert-ok' : 'alert-err' ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        