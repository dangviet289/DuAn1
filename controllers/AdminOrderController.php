<?php

require_once './models/Order.php';

class AdminOrderController
{
    public function list()
    {
        requireAdminOrStaffAccess();
        $orders = Order::getAll();
        require_once './views/admin/orders/list.php';
    }

    public function detail()
    {
        requireAdminOrStaffAccess();

        $orderId = (int) ($_GET['id'] ?? 0);
        if ($orderId <= 0) {
            header('Location: ' . $this->orderListUrl());
            exit;
        }

        $order = Order::getById($orderId);
        if (!$order) {
            header('Location: ' . $this->orderListUrl());
            exit;
        }

        $items = Order::getItemsByOrderId($orderId);
        require_once './views/admin/orders/detail.php';
    }

    public function confirm()
    {
        requireAdminOrStaffAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->orderListUrl());
            exit;
        }

        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlashMessage('order', 'error', 'Phiên làm việc không hợp lệ. Vui lòng thử lại.');
            header('Location: ' . $this->orderListUrl());
            exit;
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $order = Order::getById($orderId);

        if (!$order || ($order['status'] ?? '') !== 'pending') {
            setFlashMessage('order', 'error', 'Không thể xác nhận đơn hàng này.');
            header('Location: ' . $this->orderDetailUrl($orderId));
            exit;
        }

        Order::updateStatus($orderId, 'confirmed');
        setFlashMessage('order', 'success', 'Đã xác nhận đơn hàng #' . $orderId . '.');

        header('Location: ' . $this->orderDetailUrl($orderId));
        exit;
    }

    private function orderListUrl(): string
    {
        return isStaff()
            ? BASE_URL . '?act=staff-orders'
            : BASE_URL_ADMIN . '?act=order-list';
    }

    private function orderDetailUrl(int $orderId): string
    {
        if (isStaff()) {
            return BASE_URL . '?act=staff-order-detail&id=' . $orderId;
        }

        return BASE_URL_ADMIN . '?act=admin-order-detail&id=' . $orderId;
    }
}
