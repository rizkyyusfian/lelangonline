<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$database = getenv('DB_DATABASE') ?: 'p7_lelangonline';
$username = getenv('DB_USERNAME');
if (!$username || !preg_match('/^p[0-9]+_lelangonline$/D', $database)) {
    http_response_code(503);
    if (PHP_SAPI === 'cli') throw new RuntimeException('Set DB_USERNAME and use a local demo database.');
    exit('Database demo belum dikonfigurasi.');
}
try {
    $db = new mysqli('127.0.0.1', $username, (string) getenv('DB_PASSWORD'), $database, 3306);
    $db->set_charset('utf8mb4');
    return $db;
} catch (mysqli_sql_exception $error) {
    http_response_code(503);
    if (PHP_SAPI === 'cli') throw new RuntimeException('Check local MySQL and the demo schema.');
    exit('Database tidak tersedia.');
}
