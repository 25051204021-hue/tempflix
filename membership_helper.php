<?php
declare(strict_types=1);
if (!function_exists('punyaMembershipAktif')) {


/**
 * Mengecek apakah user memiliki akses membership aktif.
 * Role 'admin' selalu dikecualikan (selalu memiliki akses).
 */
function punyaMembershipAktif(PDO $pdo, int $userId, string $role): bool
{
    if ($role === 'admin') {
        return true;
    }

    if ($userId <= 0) {
        return false;
    }

    $stmt = $pdo->prepare("
        SELECT id
        FROM payments
        WHERE user_id = :uid
          AND status = 'paid'
          AND (expires_at IS NULL OR expires_at > NOW())
        ORDER BY COALESCE(expires_at, paid_at, created_at) DESC
        LIMIT 1
    ");
    $stmt->execute(['uid' => $userId]);

    return (bool)$stmt->fetchColumn();
}

function paketMembershipUntukUmur(int $umur): array
{
    $hargaBulanan = $umur >= 18 ? 10000 : 5000;
    $hargaTigaBulan = $umur >= 18 ? 25000 : 12000;

    return [
        'basic_30' => [
            'name' => 'Paket Bulanan (30 Hari)',
            'amount' => $hargaBulanan,
            'days' => 30,
            'desc' => 'Akses penuh streaming Movie & Series HD selama 30 hari.'
        ],
        'pro_90' => [
            'name' => 'Paket 3 Bulan (90 Hari)',
            'amount' => $hargaTigaBulan,
            'days' => 90,
            'desc' => 'Akses penuh streaming Movie & Series selama 90 hari (lebih hemat).'
        ],
    ];
}

/**
 * Mewajibkan user memiliki membership aktif sebelum masuk halaman.
 * Role 'admin' dikecualikan dan langsung lolos.
 */
function wajibLanggananAktif(): void
{
    global $pdo;

    $userId = (int)($_SESSION['user_id'] ?? 0);
    $role   = (string)($_SESSION['role'] ?? 'user');

    if ($role === 'admin') {
        $_SESSION['has_membership'] = true;
        return;
    }

    if (!isset($pdo) || !($pdo instanceof PDO)) {
        require __DIR__ . '/database.php';
    }

    $aktif = punyaMembershipAktif($pdo, $userId, $role);
    $_SESSION['has_membership'] = $aktif;

    if (!$aktif) {
        $_SESSION['tf_view'] = 'membership';
        header('Location: ./');
        exit;
    }
}
}
