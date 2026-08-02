<?php

class Order
{
    public static function getAll()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM orders ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function createOrder($userId, $data)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "INSERT INTO orders (user_id, sub_total, shipping_fee, discount, total_price, status, payment_method, payment_status, receiver_name, phone, address, note)
             VALUES (:user_id, :sub_total, :shipping_fee, :discount, :total_price, 'pending', :payment_method, 'unpaid', :receiver_name, :phone, :address, :note)"
        );

        $ok = $stmt->execute([
            ':user_id' => (int) $userId,
            ':sub_total' => (float) ($data['sub_total'] ?? 0),
            ':shipping_fee' => (float) ($data['shipping_fee'] ?? 0),
            ':discount' => (float) ($data['discount'] ?? 0),
            ':total_price' => (float) ($data['total_price'] ?? 0),
            ':payment_method' => $data['payment_method'] ?? 'cod',
            ':receiver_name' => $data['receiver_name'] ?? '',
            ':phone' => $data['phone'] ?? '',
            ':address' => $data['address'] ?? '',
            ':note' => $data['note'] ?? '',
        ]);

        if (!$ok) {
            return false;
        }

        return (int) $conn->lastInsertId();
    }

    public static function createOrderItem($orderId, $product, $data)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "INSERT INTO order_items (order_id, product_id, variant_id, product_name, color, storage, quantity, price)
             VALUES (:order_id, :product_id, :variant_id, :product_name, :color, :storage, :quantity, :price)"
        );

        return $stmt->execute([
            ':order_id' => (int) $orderId,
            ':product_id' => (int) ($product['id'] ?? 0),
            ':variant_id' => !empty($data['variant_id']) ? (int) $data['variant_id'] : null,
            ':product_name' => $product['name'] ?? '',
            ':color' => $data['color'] ?? null,
            ':storage' => $data['storage'] ?? null,
            ':quantity' => (int) ($data['quantity'] ?? 1),
            ':price' => (float) ($data['price'] ?? 0),
        ]);
    }

    public static function getByUserId($userId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
        $stmt->execute([':user_id' => (int) $userId]);
        return $stmt->fetchAll();
    }

    public static function getByIdAndUserId($orderId, $userId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute([
            ':id' => (int) $orderId,
            ':user_id' => (int) $userId,
        ]);
        return $stmt->fetch();
    }

    public static function getItemsByOrderId($orderId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = :order_id ORDER BY id ASC");
        $stmt->execute([':order_id' => (int) $orderId]);
        return $stmt->fetchAll();
    }
}
