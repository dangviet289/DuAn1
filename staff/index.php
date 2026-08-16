<?php
session_start();

require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

requireAdminOrStaffAccess();

if (isAdmin()) {
    header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
    exit;
}

if (!isStaff()) {
    denyAccess('Bạn không có quyền truy cập.');
}

require_once __DIR__ . '/../views/staff/dashboard.php';
