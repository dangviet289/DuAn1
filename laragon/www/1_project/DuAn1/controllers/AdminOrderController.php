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
}
