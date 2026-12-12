<?php
require __DIR__ . '/database.php';
require_once __DIR__ . '/midtrans.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'method_not_allowed']);
    exit;
}

try {
    $config = midtransConfig();
} catch (RuntimeException $e) {
    error_log('TEMPFLIX Midtrans configuration error: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['error' => 'payment_not_configured']);
    exit;
}

if ($config === null) {
    http_response_code(503);
    echo json_encode(['error' => 'payment_not_configured']);
    exit;
}

$notification = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($notification)
    || !midtransVerifyNotificationSignature($notification, $config['signature_secret_key'])) {
    http_response_code(403);
    echo json_encode(['error' => 'invalid_notification']);
    exit;
}

$orderId = $notification['order_id'];

try {
    $paymentStmt = $pdo->prepare("
        SELECT id, order_id, amount, plan_name, status
        FROM payments
        WHERE order_id = :order_id
        LIMIT 1
    ");
    $paymentStmt->execute(['order_id' => $orderId]);
    $payment = $paymentStmt->fetch();
    if (!$payment) {
        http_response_code(404);
        echo json_encode(['error' => 'payment_not_found']);
        exit;
    }

    $gatewayStatus = midtransFetchTransactionStatus($config, $orderId);
    $expectedAmount = number_format((float)$payment['amount'], 2, '.', '');
    $reportedAmount = number_format((float)($gatewayStatus['gross_amount'] ?? -1), 2, '.', '');
    if (($gatewayStatus['order_id'] ?? '') !== $orderId
        || $reportedAmount !== $expectedAmount) {
        throw new RuntimeException('Midtrans status response did not match the stored order.');
    }

    $transactionStatus = (string)($gatewayStatus['transaction_status'] ?? '');
    $fraudStatus = (string)($gatewayStatus['fraud_status'] ?? '');
    if ($transactionStatus === 'settlement'
        || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
        $newStatus = 'paid';
    } elseif ($transactionStatus === 'pending') {
        $newStatus = 'pending';
    } elseif ($transactionStatus === 'expire') {
        $newStatus = 'expired';
    } elseif (in_array($transactionStatus, ['deny', 'cancel'], true)) {
        $newStatus = 'failed';
    } elseif (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
        $newStatus = 'refunded';
    } else {
        throw new RuntimeException('Midtrans returned an unsupported transaction status.');
    }

    $daysByPlan = [
        'Paket Bulanan (30 Hari)' => 30,
        'Paket 3 Bulan (90 Hari)' => 90
    ];

    $pdo->beginTransaction();
    $lockStmt = $pdo->prepare("
        SELECT status, plan_name
        FROM payments
        WHERE id = :id
        FOR UPDATE
    ");
    $lockStmt->execute(['id' => (int)$payment['id']]);
    $lockedPayment = $lockStmt->fetch();

    if ($lockedPayment
        && !in_array($lockedPayment['status'], ['paid', 'refunded'], true)) {
        if ($newStatus === 'paid') {
            $planName = (string)$lockedPayment['plan_name'];
            if (!isset($daysByPlan[$planName])) {
                throw new RuntimeException('Stored payment plan is not recognized.');
            }
            $updateStmt = $pdo->prepare("
                UPDATE payments
                SET status = 'paid', paid_at = COALESCE(paid_at, NOW()),
                    expires_at = COALESCE(expires_at, DATE_ADD(NOW(), INTERVAL :days DAY))
                WHERE id = :id
            ");
            $updateStmt->execute([
                'days' => $daysByPlan[$planName],
                'id' => (int)$payment['id']
            ]);
        } else {
            $updateStmt = $pdo->prepare("
                UPDATE payments
                SET status = :status
                WHERE id = :id
            ");
            $updateStmt->execute([
                'status' => $newStatus,
                'id' => (int)$payment['id']
            ]);
        }
    } elseif ($lockedPayment && $lockedPayment['status'] === 'paid' && $newStatus === 'refunded') {
        $updateStmt = $pdo->prepare("
            UPDATE payments
            SET status = 'refunded', expires_at = NOW()
            WHERE id = :id
        ");
        $updateStmt->execute(['id' => (int)$payment['id']]);
    }

    $pdo->commit();
    http_response_code(200);
    echo json_encode(['status' => 'ok']);
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('TEMPFLIX Midtrans notification failed: ' . $e->getMessage());
    http_response_code(502);
    echo json_encode(['error' => 'notification_processing_failed']);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('TEMPFLIX payment update failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'notification_processing_failed']);
}
