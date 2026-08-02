<?php

require_once './models/Coupon.php';

class AdminCouponController
{
    public function list()
    {
        requireAdminAccess();
        $coupons = Coupon::getAll();
        require_once './views/admin/coupons/list.php';
    }

    public function showCreate()
    {
        requireAdminAccess();
        require_once './views/admin/coupons/create.php';
    }

    public function store()
    {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'code' => trim($_POST['code'] ?? ''),
                'type' => trim($_POST['type'] ?? 'percent'),
                'value' => trim($_POST['value'] ?? 0),
                'min_order_value' => trim($_POST['min_order_value'] ?? 0),
                'max_discount' => trim($_POST['max_discount'] ?? 0),
                'quantity' => trim($_POST['quantity'] ?? 0),
                'used' => trim($_POST['used'] ?? 0),
                'start_date' => !empty($_POST['start_date']) ? trim($_POST['start_date']) : null,
                'end_date' => !empty($_POST['end_date']) ? trim($_POST['end_date']) : null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];

            if ($data['code'] === '') {
                die('Vui lòng nhập mã khuyến mãi');
            }

            Coupon::create($data);
            header('Location: ' . BASE_URL_ADMIN . '?act=coupon-list');
            exit();
        }
    }

    public function showEdit()
    {
        requireAdminAccess();
        $couponId = $_GET['coupon_id'] ?? null;
        if (!$couponId) {
            header('Location: ' . BASE_URL_ADMIN . '?act=coupon-list');
            exit();
        }

        $coupon = Coupon::getById($couponId);
        if (!$coupon) {
            header('Location: ' . BASE_URL_ADMIN . '?act=coupon-list');
            exit();
        }

        require_once './views/admin/coupons/edit.php';
    }

    public function update()
    {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $couponId = $_POST['coupon_id'] ?? null;
            if (!$couponId) {
                die('Thiếu mã khuyến mãi');
            }

            $data = [
                'code' => trim($_POST['code'] ?? ''),
                'type' => trim($_POST['type'] ?? 'percent'),
                'value' => trim($_POST['value'] ?? 0),
                'min_order_value' => trim($_POST['min_order_value'] ?? 0),
                'max_discount' => trim($_POST['max_discount'] ?? 0),
                'quantity' => trim($_POST['quantity'] ?? 0),
                'used' => trim($_POST['used'] ?? 0),
                'start_date' => !empty($_POST['start_date']) ? trim($_POST['start_date']) : null,
                'end_date' => !empty($_POST['end_date']) ? trim($_POST['end_date']) : null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];

            Coupon::update($couponId, $data);
            header('Location: ' . BASE_URL_ADMIN . '?act=coupon-list');
            exit();
        }
    }

    public function delete()
    {
        requireAdminAccess();
        $couponId = $_GET['coupon_id'] ?? null;
        if ($couponId) {
            Coupon::delete($couponId);
        }

        header('Location: ' . BASE_URL_ADMIN . '?act=coupon-list');
        exit();
    }
}
