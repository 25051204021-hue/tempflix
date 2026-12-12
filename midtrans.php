<?php
if (!function_exists('midtransConfig')) {


function midtransConfig(): ?array
{
    $serverKey = trim((string)getenv('MIDTRANS_SERVER_KEY'));
    $clientKey = trim((string)getenv('MIDTRANS_CLIENT_KEY'));
    $signatureSecretKey = trim((string)getenv('MIDTRANS_SIGNATURE_SECRET_KEY'));

    if ($serverKey === '' && $clientKey === '' && $signatureSecretKey === '') {
        return null;
    }
    if ($serverKey === '' || $clientKey === '' || $signatureSecretKey === '') {
        throw new RuntimeException('Midtrans server/client/signature secret key configuration is incomplete.');
    }

    $isProduction = filter_var(
        getenv('MIDTRANS_IS_PRODUCTION') ?: 'false',
        FILTER_VALIDATE_BOOLEAN
    );

    return [
        'server_key' => $serverKey,
        'client_key' => $clientKey,
        'signature_secret_key' => $signatureSecretKey,
        'is_production' => $isProduction,
        'api_url' => $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com',
        'snap_js_url' => $isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js'
    ];
}

function midtransRequest(array $config, string $method, string $path, ?array $payload = null): array
{
    $curl = curl_init($config['api_url'] . $path);
    if ($curl === false) {
        throw new RuntimeException('Could not initialize the Midtrans request.');
    }

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
        CURLOPT_USERPWD => $config['server_key'] . ':',
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ];

    if ($method === 'POST') {
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = $json;
        $options[CURLOPT_HTTPHEADER][] = 'Content-Type: application/json';
    } else {
        $options[CURLOPT_HTTPGET] = true;
    }

    curl_setopt_array($curl, $options);
    $response = curl_exec($curl);
    $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($response === false) {
        throw new RuntimeException('Midtrans request failed: ' . $curlError);
    }
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException('Midtrans returned HTTP ' . $status . '.');
    }

    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('Midtrans returned an invalid response.');
    }

    return $decoded;
}

function midtransCreateSnapToken(array $config, array $transaction): string
{
    $response = midtransRequest($config, 'POST', '/snap/v1/transactions', $transaction);
    $token = $response['token'] ?? '';
    if (!is_string($token) || $token === '') {
        throw new RuntimeException('Midtrans did not return a Snap token.');
    }

    return $token;
}

function midtransFetchTransactionStatus(array $config, string $orderId): array
{
    return midtransRequest(
        $config,
        'GET',
        '/v2/' . rawurlencode($orderId) . '/status'
    );
}

function midtransVerifyNotificationSignature(array $notification, string $signatureSecretKey): bool
{
    foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $field) {
        if (!isset($notification[$field]) || !is_string($notification[$field])) {
            return false;
        }
    }

    $expected = hash(
        'sha512',
        $notification['order_id']
            . $notification['status_code']
            . $notification['gross_amount']
            . $signatureSecretKey
    );

    return hash_equals($expected, strtolower($notification['signature_key']));
}

}
