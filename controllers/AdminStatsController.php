<?php

class AdminStatsController
{
    public function index(): void
    {
        requireAdminAccess();

        $conn = connectDB();

        $totalOrders = (int) $conn->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        $pendingOrders = (int) $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
        $completedOrders = (int) $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
        $cancelledOrders = (int) $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn();

        $totalRevenue = (float) $conn->query(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status NOT IN ('cancelled')"
        )->fetchColumn();
        $monthRevenue = (float) $conn->query(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders
             WHERE status NOT IN ('cancelled')
               AND MONTH(created_at) = MONTH(CURDATE())
               AND YEAR(created_at) = YEAR(CURDATE())"
        )->fetchColumn();
        $todayOrders = (int) $conn->query(
            "SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()"
        )->fetchColumn();

        $totalProducts = (int) $conn->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $activeProducts = (int) $conn->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
        $lowStockProducts = (int) $conn->query('SELECT COUNT(*) FROM products WHERE stock <= 5 AND is_active = 1')->fetchColumn();

        $totalCustomers = (int) $conn->query(
            "SELECT COUNT(*) FROM users WHERE role_id = 'customer' OR role_id IS NULL"
        )->fetchColumn();
        $newCustomersMonth = (int) $conn->query(
            "SELECT COUNT(*) FROM users
             WHERE (role_id = 'customer' OR role_id IS NULL)
               AND MONTH(created_at) = MONTH(CURDATE())
               AND YEAR(created_at) = YEAR(CURDATE())"
        )->fetchColumn();

        $activeCoupons = (int) $conn->query('SELECT COUNT(*) FROM coupons WHERE is_active = 1')->fetchColumn();
        $totalReviews = (int) $conn->query('SELECT COUNT(*) FROM reviews')->fetchColumn();

        $ordersByStatusStmt = $conn->query(
            'SELECT status, COUNT(*) AS total FROM orders GROUP BY status ORDER BY total DESC'
        );
        $ordersByStatus = $ordersByStatusStmt->fetchAll() ?: [];

        $recentOrdersStmt = $conn->query(
            'SELECT o.id, o.total_price, o.status, o.created_at, o.receiver_name
             FROM orders o
             ORDER BY o.created_at DESC
             LIMIT 8'
        );
        $recentOrders = $recentOrdersStmt->fetchAll() ?: [];

        $topProductsStmt = $conn->query(
            'SELECT name, sold, stock, price
             FROM products
             ORDER BY sold DESC, id DESC
             LIMIT 5'
        );
        $topProducts = $topProductsStmt->fetchAll() ?: [];

        require './views/admin/stats/index.php';
    }
}
