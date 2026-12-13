<?php
declare(strict_types=1);

/**
 * Database configuration.
 * Update these values for a hosting provider when deploying.
 * PDO is used with prepared statements to prevent SQL injection.
 */
$localConfigPath = __DIR__ . '/database.local.php';
$localConfig = [];

if (is_file($localConfigPath)) {
    $loadedConfig = require $localConfigPath;
    if (!is_array($loadedConfig)) {
        http_response_code(500);
        die('Invalid local database configuration. Expected an array.');
    }
    $localConfig = $loadedConfig;
}

$dbName = getenv('DB_NAME') ?: ($localConfig['name'] ?? 'sentinel_academy');
$dbUser = getenv('DB_USER') ?: ($localConfig['user'] ?? 'root');
$dbPass = getenv('DB_PASS') ?: ($localConfig['password'] ?? '');
$dbHost = getenv('DB_HOST') ?: ($localConfig['host'] ?? '127.0.0.1');
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $exception) {
    http_response_code(500);
    die('Database connection unavailable. Please import sql/schema.sql and verify config/database.php.');
}
