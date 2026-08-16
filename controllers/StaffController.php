<?php

require_once __DIR__ . '/../models/Product.php';

class StaffController
{
    public function dashboard()
    {
        requireAdminOrStaffAccess();
        require_once __DIR__ . '/../views/staff/dashboard.php';
    }

    // Xem danh sách đơn hàng
    public function viewOrders()
    {
        requireAdminOrStaffAccess();
        $conn = connectDB();
        $stmt = $conn->prepare("
            SELECT o.id, o.user_id, u.full_name, o.status,
                   o.total_price AS total_amount, o.created_at
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute();
        $orders = $stmt->fetchAll();
        
        require_once __DIR__ . '/../views/staff/orders.php';
    }

    // Xem chi tiết đơn hàng
    public function viewOrderDetail()
    {
        requireAdminOrStaffAccess();
        $orderId = $_GET['id'] ?? null;
        if (!$orderId) {
            header('Location: ' . BASE_URL . '?act=staff-orders');
            exit;
        }

        $conn = connectDB();
        
        $stmt = $conn->prepare("
            SELECT o.*, o.total_price AS total_amount, u.full_name, u.email, u.phone
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.id = ?
        ");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            header('Location: ' . BASE_URL . '?act=staff-orders');
            exit;
        }

        $stmt = $conn->prepare("
            SELECT oi.*, p.name as product_name 
            FROM order_items oi 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll();

        require_once __DIR__ . '/../views/staff/order-detail.php';
    }

    // Xem danh sách khách hàng
    public function viewCustomers()
    {
        requireAdminOrStaffAccess();
        $conn = connectDB();
        $stmt = $conn->prepare("
            SELECT u.id, u.full_name, u.email, u.phone, u.created_at,
                   COUNT(o.id) as total_orders, SUM(o.total_price) as total_spent
            FROM users u 
            LEFT JOIN orders o ON u.id = o.user_id 
            WHERE u.role_id = 'customer' OR u.role_id IS NULL
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ");
        $stmt->execute();
        $customers = $stmt->fetchAll();

        require_once __DIR__ . '/../views/staff/customers.php';
    }

    // Xem danh sách đánh giá/bình luận
    public function viewReviews()
    {
        requireAdminOrStaffAccess();
        $conn = connectDB();
        $stmt = $conn->prepare("
            SELECT r.id, r.product_id, p.name as product_name, r.user_id, u.full_name as user_name,
                   r.rating, r.comment, r.created_at
            FROM reviews r 
            LEFT JOIN products p ON r.product_id = p.id 
            LEFT JOIN users u ON r.user_id = u.id 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute();
        $reviews = $stmt->fetchAll();

        require_once __DIR__ . '/../views/staff/reviews.php';
    }

    // Xem thống kê/dashboard
    public function viewStats()
    {
        requireAdminOrStaffAccess();
        $conn = connectDB();
        
        // Tổng số đơn hàng
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders");
        $stmt->execute();
        $totalOrders = $stmt->fetch()['total'];

        // Doanh thu
        $stmt = $conn->prepare("SELECT SUM(total_price) as total FROM orders");
        $stmt->execute();
        $totalRevenue = $stmt->fetch()['total'] ?? 0;

        // Số sản phẩm
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM products");
        $stmt->execute();
        $totalProducts = $stmt->fetch()['total'];

        // Số khách hàng
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE role_id != 'admin'");
        $stmt->execute();
        $totalCustomers = $stmt->fetch()['total'];

        // Top products by sold count (for staff chart)
        $stmt = $conn->prepare("SELECT id, name, sold FROM products ORDER BY sold DESC LIMIT 12");
        $stmt->execute();
        $productSales = $stmt->fetchAll();

        require_once __DIR__ . '/../views/staff/stats.php';
    }
}
