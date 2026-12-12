<?php
$settings = [
    'APP_ENV' => 'production',
    'TEMPFLIX_DB_HOST' => 'localhost',
    'TEMPFLIX_DB_NAME' => '',
    'TEMPFLIX_DB_USER' => '',
    'TEMPFLIX_DB_PASSWORD' => '',
    'TEMPFLIX_SECURE_COOKIES' => 'true',
    'TEMPFLIX_RATE_LIMIT_KEY' => '',
    'MIDTRANS_SERVER_KEY' => '',
    'MIDTRANS_CLIENT_KEY' => '',
    'MIDTRANS_SIGNATURE_SECRET_KEY' => '',
    'MIDTRANS_IS_PRODUCTION' => 'false',
    'STREAMFLIX_GMAIL_ADDRESS' => '',
    'STREAMFLIX_GMAIL_APP_PASSWORD' => '',
    'STREAMFLIX_SMTP_HOST' => 'smtp.gmail.com',
    'STREAMFLIX_SMTP_PORT' => '587'
];

$requiredSettings = [
    'TEMPFLIX_DB_NAME',
    'TEMPFLIX_DB_USER',
    'TEMPFLIX_DB_PASSWORD',
    'TEMPFLIX_RATE_LIMIT_KEY'
];
$missingSettings = array_filter(
    $requiredSettings,
    static fn(string $name): bool => trim($settings[$name]) === ''
);

if ($missingSettings) {
    error_log('TEMPFLIX private configuration is missing required settings: ' . implode(', ', $missingSettings));
    http_response_code(500);
    exit('Layanan sedang tidak tersedia.');
}

$midtransKeyNames = [
    'MIDTRANS_SERVER_KEY',
    'MIDTRANS_CLIENT_KEY',
    'MIDTRANS_SIGNATURE_SECRET_KEY'
];
$midtransKeyCount = count(array_filter(
    $midtransKeyNames,
    static fn(string $name): bool => trim($settings[$name]) !== ''
));
if ($midtransKeyCount !== 0 && $midtransKeyCount !== count($midtransKeyNames)) {
    error_log('TEMPFLIX private configuration must include all three Midtrans keys or none.');
    http_response_code(500);
    exit('Layanan sedang tidak tersedia.');
}

foreach ($settings as $name => $value) {
    if ($value !== '') {
        putenv($name . '=' . $value);
    }
}
