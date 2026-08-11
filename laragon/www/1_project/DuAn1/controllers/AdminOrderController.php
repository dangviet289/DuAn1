<?php

require_once './models/Order.php';

class AdminOrderController
{
    public function list()
    {
        requireAdminAccess();
        $orders = Order::getAll();
        require_once './views/admin/orders/list.php';
    }

    public function detail()
    {
        requireAdminAccess();

        $orderId = (int) ($_GET['id'] ?? 0);
        if ($orderId <= 0) {
            header('Location: ' . BASE_URL_ADMIN . '?act=order-list');
            exit;
        }

        $order = Order::getById($orderId);
        if (!$order) {
            header('Location: ' . BASE_URL_ADMIN . '?act=order-list');
            exit;
        }

        $items = Order::getItemsByOrderId($orderId);
        require_once './views/admin/orders/detail.php';
    }

    public function confirm()
    {
        requireAdminAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL_ADMIN . '?act=order-list');
            exit;
        }

        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlashMessage('order', 'error', 'Phiên làm việc không hợp lệ. Vui lòng thử lại.');
            header('Location: ' . BASE_URL_ADMIN . '?act=order-list');
            exit;
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $order = Order::getById($orderId);

        if (!$order || ($order['status'] ?? '') !== 'pending') {
            setFlashMessage('order', 'error', 'Không thể xác nhận đơn hàng này.');
            header('Location: ' . BASE_URL_ADMIN . '?act=admin-order-detail&id=' . $orderId);
            exit;
        }

        Order::updateStatus($orderId, 'confirmed');
        setFlashMessage('order', 'success', 'Đã xác nhận đơn hàng #' . $orderId . '.');

        header('Location: ' . BASE_URL_ADMIN . '?act=admin-order-detail&id=' . $orderId);
        exit;
    }
}
