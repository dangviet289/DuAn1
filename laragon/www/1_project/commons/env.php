<?php

// Tự nhận đường dẫn thư mục dự án, vì vậy có thể đổi tên thư mục trong htdocs.
$httpsEnabled = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$scheme = $httpsEnabled ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/DA1/index.php');
$basePath = rtrim(dirname($scriptName), '/');
$basePath = preg_replace('#/(admin|staff)$#', '', $basePath);
$basePath = $basePath === '/' ? '' : $basePath;

define('BASE_URL', $scheme . '://' . $host . $basePath . '/');
define('BASE_URL_ADMIN', BASE_URL . 'admin/');

define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'project_1');

define('PATH_ROOT', __DIR__ . '/../');
