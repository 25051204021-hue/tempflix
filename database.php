<?php
if (isset($koneksi, $pdo) && $pdo instanceof PDO) { return; }
$environment = strtolower((string)(getenv('APP_ENV') ?: 'development'));
if ($environment === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
$host         = trim((string)(getenv('TEMPFLIX_DB_HOST') ?: 'localhost'));
$dbname       = trim((string)(getenv('TEMPFLIX_DB_NAME') ?: 'streamflix'));
$username     = trim((string)(getenv('TEMPFLIX_DB_USER') ?: ($environment === 'production' ? '' : 'root')));
$password     = (string)(getenv('TEMPFLIX_DB_PASSWORD') ?: '');

if ($environment === 'production' && ($username === '' || $password === '')) {
    error_log('TEMPFLIX database configuration is incomplete for production.');
    http_response_code(500);
    exit('Layanan sedang tidak tersedia.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli($host, $username, $password, $dbname);
    $koneksi->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log('TEMPFLIX MySQLi connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Layanan sedang tidak tersedia.');
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    error_log('TEMPFLIX PDO connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Layanan sedang tidak tersedia.');
}
