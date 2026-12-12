<?php
// Pintu masuk tunggal seluruh halaman pengguna pada URL utama (/), kecuali Panel Admin (/admin-dashboard).
require __DIR__ . '/database.php';
require __DIR__ . '/security.php';
require __DIR__ . '/membership_helper.php';

// 1. Tangkap parameter navigasi GET, simpan ke sesi, lalu bersihkan URL kembali ke ./
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['token'])) {
        $_SESSION['tf_view'] = 'reset-password';
        $_SESSION['tf_params'] = ['token' => trim((string)$_GET['token'])];
        header('Location: ./', true, 302);
        exit;
    }

    if (isset($_GET['payment'])) {
        $_SESSION['tf_view'] = 'membership';
        $_SESSION['tf_flash_payment'] = trim((string)$_GET['payment']);
        header('Location: ./', true, 302);
        exit;
    }

    if (isset($_GET['q'])) {
        $_SESSION['tf_view'] = 'dashboard';
        $_SESSION['tf_params'] = ['q' => trim((string)$_GET['q'])];
        header('Location: ./', true, 302);
        exit;
    }

    if (isset($_GET['nav'])) {
        $nav = trim((string)$_GET['nav']);
        if (in_array($nav, ['login', 'register', 'lupa-password', 'membership', 'dashboard'], true)) {
            $_SESSION['tf_view'] = $nav;
            $_SESSION['tf_params'] = [];
        } elseif ($nav === 'reset-password') {
            $_SESSION['tf_view'] = 'reset-password';
            $_SESSION['tf_params'] = ['token' => trim((string)($_GET['token'] ?? ''))];
        } elseif ($nav === 'player') {
            $_SESSION['tf_view'] = 'player';
            $_SESSION['tf_params'] = [
                'id' => (int)($_GET['id'] ?? 0),
                'episode_id' => (int)($_GET['episode_id'] ?? 0),
            ];
        } elseif ($nav === 'profil') {
            $_SESSION['tf_view'] = 'profil';
            $_SESSION['tf_params'] = [
                'tab' => trim((string)($_GET['tab'] ?? 'avatar')) ?: 'avatar',
            ];
        }
        header('Location: ./', true, 302);
        exit;
    }
}

// 2. Deteksi pengiriman formulir POST langsung pada URL utama (./)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (array_key_exists('q_search', $_POST)) {
        verifikasiCsrf();
        $_SESSION['tf_view'] = 'dashboard';
        $_SESSION['tf_params'] = ['q' => trim((string)$_POST['q_search'])];
        header('Location: ./', true, 302);
        exit;
    }
    if (isset($_POST['login'])) {
        $_SESSION['tf_view'] = 'login';
    } elseif (isset($_POST['Register'])) {
        $_SESSION['tf_view'] = 'register';
    } elseif (isset($_POST['cek_akun']) || isset($_POST['verifikasi_jawaban']) || isset($_POST['verifikasi_kode'])) {
        $_SESSION['tf_view'] = 'lupa-password';
    } elseif (isset($_POST['simpan_sandi_baru'])) {
        $_SESSION['tf_view'] = 'reset-password';
    } elseif (isset($_POST['bayar_membership'])) {
        $_SESSION['tf_view'] = 'membership';
    } elseif (isset($_POST['kirim_komentar'])) {
        $_SESSION['tf_view'] = 'player';
    } elseif (isset($_POST['simpan_avatar'])) {
        $_SESSION['tf_view'] = 'profil';
        $_SESSION['tf_params']['tab'] = 'avatar';
    } elseif (isset($_POST['cek_username']) || isset($_POST['ganti_username'])) {
        $_SESSION['tf_view'] = 'profil';
        $_SESSION['tf_params']['tab'] = 'username';
    } elseif (isset($_POST['ubah_password'])) {
        $_SESSION['tf_view'] = 'profil';
        $_SESSION['tf_params']['tab'] = 'password';
    } elseif (isset($_POST['ubah_keamanan'])) {
        $_SESSION['tf_view'] = 'profil';
        $_SESSION['tf_params']['tab'] = 'keamanan';
    }
}

$isLoggedIn = !empty($_SESSION['isLogin']) && $_SESSION['isLogin'] === true;
$view = (string)($_SESSION['tf_view'] ?? '');
$params = is_array($_SESSION['tf_params'] ?? null) ? $_SESSION['tf_params'] : [];

if ($view === 'reset-password' && (!empty($params['token']) || isset($_POST['simpan_sandi_baru']))) {
    if (!isset($_GET['token']) && !empty($params['token'])) {
        $_GET['token'] = (string)$params['token'];
    }
    require __DIR__ . '/includes/reset-password-page-data.php';
    require __DIR__ . '/views/reset-password-page.php';
    exit;
}

if (!$isLoggedIn) {
    if (!in_array($view, ['login', 'register', 'lupa-password'], true)) {
        $view = 'login';
        $_SESSION['tf_view'] = 'login';
    }

    if ($view === 'register') {
        require __DIR__ . '/includes/register-page-data.php';
        require __DIR__ . '/views/register-page.php';
        exit;
    }

    if ($view === 'lupa-password') {
        require __DIR__ . '/smtp-mailer.php';
        $pesan = '';
        $sukses = false;
        $link_reset = '';
        $step = 1;
        $user_found = null;
        require __DIR__ . '/includes/lupa-password-handler-step1.php';
        require __DIR__ . '/includes/lupa-password-handler-step2.php';
        require __DIR__ . '/includes/lupa-password-handler-step3.php';
        require __DIR__ . '/views/lupa-password-page.php';
        exit;
    }

    require __DIR__ . '/includes/login-page-data.php';
    require __DIR__ . '/views/login-page.php';
    exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);
$role = (string)($_SESSION['role'] ?? 'user');
$aktif = punyaMembershipAktif($pdo, $userId, $role);
$_SESSION['has_membership'] = $aktif;

if (!$aktif) {
    $_SESSION['tf_view'] = 'membership';
    if (!empty($_SESSION['tf_flash_payment'])) {
        $_GET['payment'] = (string)$_SESSION['tf_flash_payment'];
        unset($_SESSION['tf_flash_payment']);
    }
    require __DIR__ . '/includes/membership-page-data.php';
    require __DIR__ . '/views/membership-page.php';
    exit;
}

if (!in_array($view, ['dashboard', 'player', 'profil'], true)) {
    $view = 'dashboard';
    $_SESSION['tf_view'] = 'dashboard';
}

if ($view === 'player') {
    $playerId = (int)($params['id'] ?? 0);
    if ($playerId > 0) {
        $_GET['id'] = $playerId;
        if (!empty($params['episode_id'])) {
            $_GET['episode_id'] = (int)$params['episode_id'];
        }
        require __DIR__ . '/includes/player-handler.php';
        require __DIR__ . '/views/player-page.php';
        exit;
    }
    $view = 'dashboard';
    $_SESSION['tf_view'] = 'dashboard';
}

if ($view === 'profil') {
    $_GET['tab'] = (string)($params['tab'] ?? 'avatar') ?: 'avatar';
    require __DIR__ . '/includes/profile-handler.php';
    require __DIR__ . '/views/profile-page.php';
    exit;
}

$_GET['q'] = (string)($params['q'] ?? '');
require __DIR__ . '/includes/dashboard-data.php';
require __DIR__ . '/views/dashboard-page.php';
