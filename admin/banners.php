<?php

chdir(__DIR__ . '/..');

$requestUsesHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'httponly' => true,
    'secure' => $requestUsesHttps,
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';
require_once __DIR__ . '/../controllers/AdminBannerController.php';

refreshAuthenticatedUser();

$act = $_GET['act'] ?? 'list';
// Actions that require admin privileges
$adminOnlyRoutes = ['create', 'store', 'edit', 'update', 'delete'];

if (in_array($act, $adminOnlyRoutes, true)) {
    requireAdminAccess();
}

switch ($act) {
    case 'list':
        (new AdminBannerController())->list();
        break;

    case 'view':
        (new AdminBannerController())->showDetail();
        break;

    case 'create':
        (new AdminBannerController())->showCreate();
        break;

    case 'store':
        (new AdminBannerController())->store();
        break;

    case 'edit':
        (new AdminBannerController())->showEdit();
        break;

    case 'update':
        (new AdminBannerController())->update();
        break;

    case 'delete':
        (new AdminBannerController())->delete();
        break;

    default:
        header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
        exit;
}
