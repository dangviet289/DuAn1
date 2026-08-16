<?php

$httpsEnabled = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$scheme = $httpsEnabled ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/Duan1/index.php');
$basePath = rtrim(dirname($scriptName), '/');
$basePath = preg_replace('#/(admin|staff)$#', '', $basePath);
$basePath = $basePath === '/' ? '' : $basePath;

if (!defined('BASE_URL')) {
	define('BASE_URL', $scheme . '://' . $host . $basePath . '/');
}

if (!defined('BASE_URL_ADMIN')) {
	define('BASE_URL_ADMIN', BASE_URL . 'admin/');
}

if (!defined('DB_HOST')) {
	define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}

if (!defined('DB_PORT')) {
	define('DB_PORT', (int) (getenv('DB_PORT') ?: 3306));
}

if (!defined('DB_USERNAME')) {
	define('DB_USERNAME', getenv('DB_USERNAME') ?: 'root');
}

if (!defined('DB_PASSWORD')) {
	define('DB_PASSWORD', getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '');
}

if (!defined('DB_NAME')) {
	define('DB_NAME', getenv('DB_NAME') ?: 'project_1');
}

if (!defined('PATH_ROOT')) {
	define('PATH_ROOT', __DIR__ . '/../');
}
