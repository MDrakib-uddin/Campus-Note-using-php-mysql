<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function loadEnv(string $path): void {
    if (!is_file($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $value = trim($value);
        if (strlen($value) >= 2 && (($value[0] === '"' && str_ends_with($value, '"')) || ($value[0] === "'" && str_ends_with($value, "'")))) $value = substr($value, 1, -1);
        $_ENV[trim($key)] = $value;
    }
}
loadEnv(dirname(__DIR__) . '/.env');

date_default_timezone_set('Asia/Dhaka');
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('campus_note_session');
session_set_cookie_params(['lifetime'=>0, 'path'=>'/', 'secure'=>$isHttps, 'httponly'=>true, 'samesite'=>'Lax']);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function envv(string $key, string $default=''): string { return (string)($_ENV[$key] ?? $default); }

try {
    $host = envv('DB_HOST', 'localhost');
    $port = envv('DB_PORT', '3306');
    $db = envv('DB_NAME', 'campus_note');
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
    $pdo = new PDO($dsn, envv('DB_USER', 'root'), envv('DB_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check .env, confirm MySQL is running, and enable pdo_mysql.');
}
