<?php
require_once dirname(__DIR__) . '/midtrans.php';

wajibLogin();

$userId = (int)($_SESSION['user_id'] ?? 0);
$username = (string)($_SESSION['username'] ?? 'User');
$role = (string)($_SESSION['role'] ?? 'user');

if ($role === 'admin') {
    header('Location: ./');
    exit;
}

if (punyaMembershipAktif($pdo, $userId, $role)) {
    header('Location: ./');
    exit;
}

$umurAkun = ambilUmurPenggunaAktif($pdo, $userId);
$paketList = paketMembershipUntukUmur($umurAkun);
$kelompokHarga = $umurAkun >= 18 ? 'usia 18 tahun ke atas' : 'usia di bawah 18 tahun';

$pesan = '';
$sukses = false;
$snapToken = null;
$midtransConfig = null;
$midtransSetupError = false;
if (($_GET['payment'] ?? '') === 'checking') {
    $pesan = 'Pembayaran sedang diverifikasi. Akses akan aktif setelah konfirmasi Midtrans diterima.';
} elseif (($_GET['payment'] ?? '') === 'failed') {
    $pesan = 'Pembayaran belum berhasil. Anda dapat mencoba kembali.';
}

try {
    $midtransConfig = midtransConfig();
} catch (RuntimeException $e) {
    error_log('TEMPFLIX Midtrans configuration error: ' . $e->getMessage());
    $midtransSetupError = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bayar_membership'])) {
    verifikasiCsrf();
    $paketInput = $_POST['paket'] ?? '';
    $paketKey = is_string($paketInput) ? $paketInput : '';

    if ($midtransConfig === null || $midtransSetupError) {
        $pesan = 'Pembayaran belum tersedia. Silakan coba kembali setelah konfigurasi pembayaran selesai.';
    } elseif (!isset($paketList[$paketKey])) {
        $pesan = 'Pilih paket membership yang valid.';
    } else {
        $paket = $paketList[$paketKey];
        $orderId = 'TF-' . gmdate('YmdHis') . '-' . $userId . '-' . bin2hex(random_bytes(6));
        $pendingCreated = false;

        try {
            $userStmt = $pdo->prepare('SELECT username, email FROM users WHERE id = :uid LIMIT 1');
            $userStmt->execute(['uid' => $userId]);
            $customer = $userStmt->fetch();
            if (!$customer || !filter_var($customer['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('An account email is required to start checkout.');
            }

            $stmt = $pdo->prepare("
                INSERT INTO payments (
                    user_id, order_id, amount, plan_name, status
                ) VALUES (
                    :uid, :order_id, :amount, :plan_name, 'pending'
                )
            ");
            $stmt->execute([
                'uid' => $userId,
                'order_id' => $orderId,
                'amount' => (int)$paket['amount'],
                'plan_name' => $paket['name']
            ]);
            $pendingCreated = true;

            $snapToken = midtransCreateSnapToken($midtransConfig, [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int)$paket['amount']
                ],
                'item_details' => [[
                    'id' => $paketKey,
                    'price' => (int)$paket['amount'],
                    'quantity' => 1,
                    'name' => $paket['name']
                ]],
                'customer_details' => [
                    'first_name' => (string)$customer['username'],
                    'email' => (string)$customer['email']
                ]
            ]);

            $updateToken = $pdo->prepare("
                UPDATE payments
                SET snap_token = :snap_token
                WHERE order_id = :order_id AND status = 'pending'
            ");
            $updateToken->execute([
                'snap_token' => $snapToken,
                'order_id' => $orderId
            ]);
        } catch (RuntimeException $e) {
            if ($pendingCreated) {
                try {
                    $failed = $pdo->prepare("
                        UPDATE payments SET status = 'failed'
                        WHERE order_id = :order_id AND status = 'pending'
                    ");
                    $failed->execute(['order_id' => $orderId]);
                } catch (PDOException $dbError) {
                    error_log('TEMPFLIX could not mark failed checkout: ' . $dbError->getMessage());
                }
            }
            error_log('TEMPFLIX Midtrans checkout failed: ' . $e->getMessage());
            $snapToken = null;
            $pesan = 'Pembayaran tidak dapat dimulai. Silakan coba lagi nanti.';
        } catch (PDOException $e) {
            error_log('TEMPFLIX payment record failed: ' . $e->getMessage());
            $snapToken = null;
            $pesan = 'Pembayaran tidak dapat dimulai. Silakan coba lagi nanti.';
        }
    }
}

$riwayatStmt = $pdo->prepare("
    SELECT order_id, plan_name, amount, status, paid_at, expires_at, created_at
    FROM payments
    WHERE user_id = :uid
    ORDER BY created_at DESC
    LIMIT 10
");
$riwayatStmt->execute(['uid' => $userId]);
$riwayatBayar = $riwayatStmt->fetchAll();
