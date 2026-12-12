<?php
// Menyediakan fungsi keamanan dan validasi yang digunakan oleh proses akun.
if (session_status() === PHP_SESSION_NONE) {
    $httpsEnabled = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || filter_var(getenv('TEMPFLIX_SECURE_COOKIES') ?: false, FILTER_VALIDATE_BOOLEAN);
    if (strtolower((string)(getenv('APP_ENV') ?: 'development')) === 'production') {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        if ($httpsEnabled) {
            header('Strict-Transport-Security: max-age=31536000');
        }
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $httpsEnabled
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

if (!function_exists('e')) {


function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function daftarPertanyaanKeamanan(): array {
    return [
        "Apa nama hewan peliharaan pertama Anda?",
        "Di kota mana Anda dilahirkan?",
        "Siapa nama guru favorit Anda saat SD?",
        "Apa makanan favorit Anda saat kecil?"
    ];
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfInput(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifikasiCsrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token)
        || empty($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid (CSRF token tidak cocok).');
    }
}

function wajibLogin(): void {
    if (empty($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
        $_SESSION['tf_view'] = 'login';
        header('Location: ./');
        exit;
    }
}

function wajibAdmin(): void {
    wajibLogin();
    if (($_SESSION['role'] ?? 'user') !== 'admin') {
        http_response_code(403);
        exit('Akses ditolak: Halaman ini khusus Admin.');
    }
}

}
