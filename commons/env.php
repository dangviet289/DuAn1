<?php

// Tự nhận đường dẫn thư mục dự án, vì vậy có thể đổi tên thư mục trong htdocs.
$httpsEnabled = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$scheme = $httpsEnabled ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/Duan1/index.php');
$basePath = rtrim(dirname($scriptName), '/');
$basePath = preg_replace('#/(admin|staff)$#', '', $basePath);
$basePath = $basePath === '/' ? '' : $basePath;

define('BASE_URL', $scheme . '://' . $host . $basePath . '/');
define('BASE_URL_ADMIN', BASE_URL . 'admin/');

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 3306));
define('DB_USERNAME', getenv('DB_USERNAME') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'du_an1');

define('PATH_ROOT', __DIR__ . '/../');
