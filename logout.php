<?php

chdir(__DIR__);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $_GET['act'] = 'logout';
    require __DIR__ . '/index.php';
    exit;
}

$requestUsesHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'httponly' => true,
    'secure' => $requestUsesHttps,
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

require_once __DIR__ . '/commons/env.php';
require_once __DIR__ . '/commons/function.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $_GET['act'] = 'logout';
    require __DIR__ . '/index.php';
    exit;
}

$csrfToken = csrfToken();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đang đăng xuất...</title>
</head>
<body>
<form id="logoutForm" method="post" action="<?= e(BASE_URL) ?>logout.php">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
</form>
<script>document.getElementById('logoutForm').submit();</script>
</body>
</html>
