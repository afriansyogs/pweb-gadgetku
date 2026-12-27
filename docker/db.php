<?php
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isHttps,
    ]);
    session_start();
}

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
$appEnv = getenv('APP_ENV');

if (
    $host === false || $host === ''
    || $port === false || $port === ''
    || $dbname === false || $dbname === ''
    || $user === false || $user === ''
    || $pass === false || $pass === ''
    || $appEnv === false || $appEnv === ''
) {
    error_log('Konfigurasi environment database belum lengkap.');
    http_response_code(500);
    die('Konfigurasi server belum lengkap.');
}

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) {
    error_log($error->getMessage());
    if ($appEnv === 'production') {
        http_response_code(500);
        die('Koneksi database gagal.');
    }
    die('Koneksi database gagal: ' . $error->getMessage());
}
