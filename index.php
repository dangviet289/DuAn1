<?php 

// Khởi tạo session
session_start();

// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

// Require toàn bộ file Controllers
require_once './controllers/HomeController.php';
require_once './controllers/AuthController.php';
require_once './controllers/AdminProductController.php';
require_once './controllers/AdminCouponController.php';
require_once './controllers/AdminOrderController.php';
require_once './controllers/AdminUserController.php';
require_once './controllers/StaffController.php';

// Require toàn bộ file Models
require_once './models/Product.php';

// Route
$act = $_GET['act'] ?? '/';
$adminRoutes = ['product-list', 'product-create', 'product-store', 'product-edit', 'product-update', 'product-delete', 'coupon-list', 'coupon-create', 'coupon-store', 'coupon-edit', 'coupon-update', 'coupon-delete', 'order-list', 'user-list'];
$staffRoutes = ['staff-dashboard', 'staff-orders', 'staff-order-detail', 'staff-customers', 'staff-reviews', 'staff-stats'];

if (in_array($act, $adminRoutes, true) || in_array($act, $staffRoutes, true)) {
    requireAdminOrStaffAccess();
}

switch ($act) {
    // Trang chủ
    case '/':
        (new HomeController())->home();
        break;
    
    // Auth Routes
    case 'login':
        (new AuthController())->login();
        break;

    case 'register':
        (new AuthController())->register();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;
    
    // Admin Routes
    case 'product-list':
        (new AdminProductController())->list();
        break;

    case 'product-create':
        (new AdminProductController())->showCreate();
        break;

    case 'product-store':
        (new AdminProductController())->store();
        break;

    case 'product-edit':
        (new AdminProductController())->showEdit();
        break;

    case 'product-update':
        (new AdminProductController())->update();
        break;

    case 'product-delete':
        (new AdminProductController())->delete();
        break;

    // Coupon Routes
    case 'coupon-list':
        (new AdminCouponController())->list();
        break;

    case 'coupon-create':
        (new AdminCouponController())->showCreate();
        break;

    case 'coupon-store':
        (new AdminCouponController())->store();
        break;

    case 'coupon-edit':
        (new AdminCouponController())->showEdit();
        break;

    case 'coupon-update':
        (new AdminCouponController())->update();
        break;

    case 'coupon-delete':
        (new AdminCouponController())->delete();
        break;

    // Order Routes
    case 'order-list':
        (new AdminOrderController())->list();
        break;

    // User Routes
    case 'user-list':
        (new AdminUserController())->list();
        break;

    // Staff Routes
    case 'staff-orders':
        (new StaffController())->viewOrders();
        break;

    case 'staff-order-detail':
        (new StaffController())->viewOrderDetail();
        break;

    case 'staff-customers':
        (new StaffController())->viewCustomers();
        break;

    case 'staff-reviews':
        (new StaffController())->viewReviews();
        break;

    case 'staff-stats':
        (new StaffController())->viewStats();
        break;
};