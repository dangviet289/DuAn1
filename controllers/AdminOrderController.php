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
        $this->updateStatus();
    }

    public function updateStatus()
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
        $targetStatus = trim((string) ($_POST['status'] ?? $_POST['target_status'] ?? 'confirmed'));
        $order = Order::getById($orderId);

        if (!$order) {
            setFlashMessage('order', 'error', 'Không tìm thấy đơn hàng.');
            header('Location: ' . $this->orderListUrl());
            exit;
        }

        $currentStatus = (string) ($order['status'] ?? 'pending');
        $allowedTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['shipping', 'cancelled'],
            'shipping' => ['delivered', 'completed', 'cancelled'],
            'delivered' => ['completed', 'cancelled'],
        ];

        if (!isset($allowedTransitions[$currentStatus]) || !in_array($targetStatus, $allowedTransitions[$currentStatus], true)) {
            setFlashMessage('order', 'error', 'Không thể chuyển trạng thái đơn hàng từ ' . orderStatusLabel($currentStatus) . ' sang ' . orderStatusLabel($targetStatus) . '.');
            header('Location: ' . $this->orderDetailUrl($orderId));
            exit;
        }

        Order::updateStatus($orderId, $targetStatus);

        $statusMessages = [
            'confirmed' => 'Đã xác nhận đơn hàng #' . $orderId . '.',
            'shipping' => 'Đã chuyển đơn hàng #' . $orderId . ' sang trạng thái Đã đóng gói & bàn giao vận chuyển.',
            'delivered' => 'Đã thông báo giao hàng thành công cho đơn hàng #' . $orderId . '. Đang chờ khách hàng xác nhận nhận hàng.',
            'completed' => 'Đã xác nhận hoàn thành đơn hàng #' . $orderId . '.',
            'cancelled' => 'Đã hủy đơn hàng #' . $orderId . '.',
        ];

        setFlashMessage('order', 'success', $statusMessages[$targetStatus] ?? 'Đã cập nhật trạng thái đơn hàng #' . $orderId . '.');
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
