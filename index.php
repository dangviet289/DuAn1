<?php 

chdir(__DIR__);

// Khởi tạo session an toàn cho khu vực khách hàng.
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

// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

// Require toàn bộ file Controllers
require_once './controllers/HomeController.php';
require_once './controllers/AuthController.php';
require_once './controllers/ProductController.php';
require_once './controllers/AdminProductController.php';
require_once './controllers/AdminCouponController.php';
require_once './controllers/AdminOrderController.php';
require_once './controllers/AdminUserController.php';
require_once './controllers/StaffController.php';
require_once './controllers/CheckoutController.php';
require_once './controllers/AccountController.php';
require_once './controllers/ContentController.php';
require_once './controllers/AdminStatsController.php';
require_once './controllers/AdminReviewController.php';

// Require toàn bộ file Models
require_once './models/Product.php';

// Route
$act = $_GET['act'] ?? '/';
$adminRoutes = ['admin-stats', 'product-list', 'product-create', 'product-store', 'product-edit', 'product-update', 'product-delete', 'coupon-list', 'coupon-create', 'coupon-store', 'coupon-edit', 'coupon-update', 'coupon-delete', 'order-list', 'admin-order-detail', 'admin-order-confirm', 'user-list', 'user-update-role', 'user-update-status', 'review-list', 'review-delete'];
$staffRoutes = ['staff-dashboard', 'staff-orders', 'staff-order-detail', 'staff-customers', 'staff-reviews', 'staff-stats'];

refreshAuthenticatedUser();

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

    // Customer Product Routes
    case 'products':
        (new ProductController())->index();
        break;

    case 'category':
        (new ProductController())->category();
        break;

    case 'product-detail':
        (new ProductController())->detail();
        break;
    
    // Admin Routes
    case 'admin-stats':
        (new AdminStatsController())->index();
        break;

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

    case 'admin-order-detail':
        (new AdminOrderController())->detail();
        break;

    case 'admin-order-confirm':
        (new AdminOrderController())->confirm();
        break;

    // User Routes
    case 'user-list':
        (new AdminUserController())->list();
        break;

    case 'user-update-role':
        (new AdminUserController())->updateRole();
        break;

    case 'user-update-status':
        (new AdminUserController())->updateStatus();
        break;

    // Cart & Checkout Routes
    case 'cart':
        (new CheckoutController())->cart();
        break;

    case 'checkout':
        (new CheckoutController())->show();
        break;

    case 'add-to-cart':
        (new CheckoutController())->addToCart();
        break;

    case 'update-cart':
        (new CheckoutController())->updateCart();
        break;

    case 'remove-cart-item':
        (new CheckoutController())->removeCartItem();
        break;

    case 'checkout-place-order':
        (new CheckoutController())->placeOrder();
        break;

    case 'apply-coupon':
        (new CheckoutController())->applyCoupon();
        break;

    case 'remove-coupon':
        (new CheckoutController())->removeCoupon();
        break;

    case 'my-orders':
        (new CheckoutController())->myOrders();
        break;

    case 'order-detail':
        (new CheckoutController())->orderDetail();
        break;

    case 'cancel-order':
        (new CheckoutController())->cancelOrder();
        break;

    case 'confirm-delivery':
        (new CheckoutController())->confirmDelivery();
        break;

    case 'order-success':
        (new CheckoutController())->orderSuccess();
        break;

    case 'review-form':
        (new CheckoutController())->reviewForm();
        break;

    case 'submit-review':
        (new CheckoutController())->submitReview();
        break;

    // Staff Routes
    case 'staff-dashboard':
        (new StaffController())->dashboard();
        break;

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

    // Review Routes (admin/staff)
    case 'review-list':
        (new AdminReviewController())->list();
        break;

    case 'review-delete':
        (new AdminReviewController())->delete();
        break;

    // Account Routes
    case 'account':
        (new AccountController())->profile();
        break;

    case 'account-update':
        (new AccountController())->updateProfile();
        break;

    case 'account-password':
        (new AccountController())->updatePassword();
        break;

    case 'address-save':
        (new AccountController())->saveAddress();
        break;

    case 'address-delete':
        (new AccountController())->deleteAddress();
        break;

    case 'page':
        (new ContentController())->page();
        break;

    case 'newsletter-subscribe':
        (new ContentController())->subscribeNewsletter();
        break;

    default:
        http_response_code(404);
        require './views/errors/404.php';
        break;
};
