<?php
// inc/config.php
// Database and application configuration loaded from environment variables.
// Automatically detects Docker vs local XAMPP when environment variables are not set.

$isDocker = file_exists('/.dockerenv');

$dbHost = getenv('DB_HOST');
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');
$dbPort = getenv('DB_PORT');

define('DB_HOST', ($dbHost !== false && $dbHost !== '') ? $dbHost : ($isDocker ? 'db' : 'localhost'));
define('DB_NAME', ($dbName !== false && $dbName !== '') ? $dbName : 'elog_barangay');
define('DB_USER', ($dbUser !== false && $dbUser !== '') ? $dbUser : 'root');
define('DB_PASS', ($dbPass !== false) ? $dbPass : '');
define('DB_PORT', ($dbPort !== false && $dbPort !== '') ? (int)$dbPort : 3306);

// Base URL configuration:
// - In Docker (or root-hosted server), set BASE_URL="" (empty string) via environment.
// - In XAMPP subfolder (/elog_barangay/...), auto-detects '/elog_barangay' if BASE_URL is not set.
$envBaseUrl = getenv('BASE_URL');
if ($envBaseUrl !== false) {
    $appBaseUrl = rtrim($envBaseUrl, '/');
} else {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $appBaseUrl = (strpos($scriptName, '/elog_barangay/') === 0) ? '/elog_barangay' : '';
}

define('APP_BASE_URL', $appBaseUrl);
define('BASE_URL', APP_BASE_URL . '/public');
