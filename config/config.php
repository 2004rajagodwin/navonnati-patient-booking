<?php

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

/**
 * Single configurable KHT API base URL for ALL backend calls
 * (Token, Doctor APIs, Patient Registration, etc.).
 *
 * Switch testing ↔ production by changing KHT_BASE_URL in .env only —
 * no PHP/JS source changes required.
 *
 * Testing:    KHT_BASE_URL=https://khtcloud.com/KHTAPIS
 * Production: KHT_BASE_URL=http://<PRODUCTION_STATIC_IP>
 */
$appEnv = strtolower(trim($_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: 'testing'));
if (!in_array($appEnv, ['testing', 'production'], true)) {
    $appEnv = 'testing';
}
define('APP_ENV', $appEnv);

$baseUrl = trim((string)(
    $_ENV['KHT_BASE_URL']
    ?? getenv('KHT_BASE_URL')
    ?: ''
));

if ($baseUrl === '') {
    throw new RuntimeException(
        'Backend API base URL is not configured. Set KHT_BASE_URL in the .env file.'
    );
}

define('BASE_URL', rtrim($baseUrl, '/') . '/');

// Patient registration path is defined in config/api_endpoints.php
// (same BASE_URL as every other KHT call — relative path only).
define(
    'KHT_PATIENT_REG_AUTH',
    filter_var($_ENV['KHT_PATIENT_REG_AUTH'] ?? getenv('KHT_PATIENT_REG_AUTH') ?: false, FILTER_VALIDATE_BOOLEAN)
);

define('CLIENT_ID', $_ENV['KHT_CLIENT_ID'] ?? getenv('KHT_CLIENT_ID') ?: '');
define('CLIENT_SECRET', $_ENV['KHT_CLIENT_SECRET'] ?? getenv('KHT_CLIENT_SECRET') ?: '');
define('DEFAULT_HOSPITAL_ID', $_ENV['KHT_DEFAULT_HOSPITAL_ID'] ?? getenv('KHT_DEFAULT_HOSPITAL_ID') ?: '1');

define('ALLOWED_ORIGIN', trim((string)($_ENV['KHT_ALLOWED_ORIGIN'] ?? getenv('KHT_ALLOWED_ORIGIN') ?: '')));
define('RATE_LIMIT_MAX', (int)($_ENV['KHT_RATE_LIMIT_MAX'] ?? getenv('KHT_RATE_LIMIT_MAX') ?: 30));
define('RATE_LIMIT_WINDOW', (int)($_ENV['KHT_RATE_LIMIT_WINDOW'] ?? getenv('KHT_RATE_LIMIT_WINDOW') ?: 60));

define('LOG_ENABLED', filter_var($_ENV['KHT_LOG_ENABLED'] ?? getenv('KHT_LOG_ENABLED') ?: true, FILTER_VALIDATE_BOOLEAN));
$logFile = $_ENV['KHT_LOG_FILE'] ?? getenv('KHT_LOG_FILE') ?: (__DIR__ . '/../logs/api.log');
$normalizedLog = str_replace('\\', '/', (string)$logFile);
$isAbsolute = ($normalizedLog[0] ?? '') === '/' || preg_match('/^[A-Za-z]:\//', $normalizedLog);
if ($logFile !== '' && !$isAbsolute) {
    $logFile = __DIR__ . '/../' . ltrim($normalizedLog, './');
}
define('LOG_FILE', $logFile);

if (LOG_ENABLED) {
    $logDir = dirname(LOG_FILE);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}