<?php
// Memvalidasi kredensial login dan membentuk sesi pengguna.

$error = '';
$login_identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    verifikasiCsrf();
    $identifierInput = $_POST['identifier'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $login_identifier = is_string($identifierInput) ? trim($identifierInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';

    if ($login_identifier === '' || $password === '') {
        $error = 'Masukkan username/email dan sandi yang valid.';
    } else {
        $rateSecret = (string)(getenv('TEMPFLIX_RATE_LIMIT_KEY')
            ?: hash('sha256', $dbname . ':' . $username . ':' . (string)getenv('TEMPFLIX_DB_PASSWORD')));
        $identifierHash = hash_hmac('sha256', strtolower($login_identifier), $rateSecret);
        $ipHash = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), $rateSecret);
        $attemptStmt = $pdo->prepare("
            SELECT COUNT(*) AS attempts
            FROM login_attempts
            WHERE identifier_hash = :identifier_hash
              AND ip_hash = :ip_hash
              AND attempted_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)
        ");
        $attemptStmt->execute([
            'identifier_hash' => $identifierHash,
            'ip_hash' => $ipHash
        ]);
        $attemptState = $attemptStmt->fetch();
        $attempts = (int)($attemptState['attempts'] ?? 0);

        if ($attempts >= 5) {
            $error = 'Terlalu banyak percobaan gagal. Coba lagi setelah 15 menit.';
        } else {
            $stmt = $koneksi->prepare('
                SELECT id, username, password_hash AS password, role
                FROM users
                WHERE username = ? OR email = ?
                LIMIT 1
            ');
            $stmt->bind_param('ss', $login_identifier, $login_identifier);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password'])) {
                $clearAttempts = $pdo->prepare("
                    DELETE FROM login_attempts
                    WHERE identifier_hash = :identifier_hash AND ip_hash = :ip_hash
                ");
                $clearAttempts->execute([
                    'identifier_hash' => $identifierHash,
                    'ip_hash' => $ipHash
                ]);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['username'] = (string)$user['username'];
                $_SESSION['role'] = (string)$user['role'];
                $_SESSION['isLogin'] = true;

                if ($user['role'] === 'admin') {
                    $_SESSION['has_membership'] = true;
                    $_SESSION['tf_view'] = 'dashboard';
                    $_SESSION['tf_params'] = [];
                    header('Location: ./');
                    exit;
                }

                $aktif = punyaMembershipAktif($pdo, (int)$user['id'], (string)$user['role']);
                $_SESSION['has_membership'] = $aktif;
                $_SESSION['tf_view'] = $aktif ? 'dashboard' : 'membership';
                $_SESSION['tf_params'] = [];

                header('Location: ./');
                exit;
            } else {
                $insertAttempt = $pdo->prepare("
                    INSERT INTO login_attempts (identifier_hash, ip_hash, attempted_at)
                    VALUES (:identifier_hash, :ip_hash, NOW())
                ");
                $insertAttempt->execute([
                    'identifier_hash' => $identifierHash,
                    'ip_hash' => $ipHash
                ]);
                $error = 'Username/email atau sandi salah.';
            }
        }
    }
}
