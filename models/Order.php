<?php

class Order
{
    public static function getAll(): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT o.*, u.full_name AS customer_name, u.email AS customer_email
             FROM orders o
             LEFT JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function createFromCart(int $userId, array $orderData, array $items, ?array $coupon = null): int
    {
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $variantId = (int) ($item['variant_id'] ?? 0);
                $quantity = max(1, (int) ($item['quantity'] ?? 1));

                if ($variantId > 0) {
                    $lock = $conn->prepare('SELECT product_id, stock FROM product_variants WHERE id = ? AND product_id = ? FOR UPDATE');
                    $lock->execute([$variantId, $productId]);
                    $variant = $lock->fetch();
                    if (!$variant || (int) $variant['stock'] < $quantity) {
                        throw new RuntimeException('Một phiên bản sản phẩm vừa hết hàng. Vui lòng kiểm tra lại giỏ hàng.');
                    }
                    $update = $conn->prepare('UPDATE product_variants SET stock = stock - ? WHERE id = ?');
                    $update->execute([$quantity, $variantId]);
                    $sync = $conn->prepare(
                        'UPDATE products
                         SET stock = (SELECT COALESCE(SUM(stock), 0) FROM product_variants WHERE product_id = ?), sold = sold + ?
                         WHERE id = ?'
                    );
                    $sync->execute([$productId, $quantity, $productId]);
                } else {
                    $lock = $conn->prepare('SELECT stock FROM products WHERE id = ? FOR UPDATE');
                    $lock->execute([$productId]);
                    $stock = $lock->fetchColumn();
                    if ($stock === false || (int) $stock < $quantity) {
                        throw new RuntimeException('Một sản phẩm vừa hết hàng. Vui lòng kiểm tra lại giỏ hàng.');
                    }
                    $update = $conn->prepare('UPDATE products SET stock = stock - ?, sold = sold + ? WHERE id = ?');
                    $update->execute([$quantity, $quantity, $productId]);
                }
            }

            if (!empty($coupon['id'])) {
                // Kiểm tra cột start_date/end_date có tồn tại không (tương thích cả DB cũ và mới)
                $checkCol = $conn->prepare("SHOW COLUMNS FROM coupons LIKE 'start_date'");
                $checkCol->execute();
                $hasDateCols = $checkCol->rowCount() > 0;

                if ($hasDateCols) {
                    $couponStmt = $conn->prepare(
                        'UPDATE coupons SET used = used + 1
                         WHERE id = ? AND is_active = 1
                           AND (quantity = 0 OR used < quantity)
                           AND (start_date IS NULL OR start_date <= CURDATE())
                           AND (end_date IS NULL OR end_date >= CURDATE())'
                    );
                } else {
                    // DB cũ dùng cột expired_at thay cho end_date
                    $checkExpired = $conn->prepare("SHOW COLUMNS FROM coupons LIKE 'expired_at'");
                    $checkExpired->execute();
                    $hasExpiredAt = $checkExpired->rowCount() > 0;

                    if ($hasExpiredAt) {
                        $couponStmt = $conn->prepare(
                            'UPDATE coupons SET used = used + 1
                             WHERE id = ? AND is_active = 1
                               AND (quantity = 0 OR used < quantity)
                               AND (expired_at IS NULL OR expired_at >= CURDATE())'
                        );
                    } else {
                        $couponStmt = $conn->prepare(
                            'UPDATE coupons SET used = used + 1
                             WHERE id = ? AND is_active = 1
                               AND (quantity = 0 OR used < quantity)'
                        );
                    }
                }

                $couponStmt->execute([(int) $coupon['id']]);
                if ($couponStmt->rowCount() !== 1) {
                    throw new RuntimeException('Mã giảm giá vừa hết lượt hoặc hết hạn.');
                }
            }

            $paymentStatus = $orderData['payment_status'] ?? ($orderData['payment_method'] === 'bank_transfer' ? 'paid' : 'unpaid');
            $orderStmt = $conn->prepare(
                "INSERT INTO orders
                 (user_id, sub_total, shipping_fee, discount, total_price, status, payment_method, payment_status, receiver_name, phone, address, note)
                 VALUES (?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?)"
            );
            $orderStmt->execute([
                $userId,
                (float) $orderData['sub_total'],
                (float) $orderData['shipping_fee'],
                (float) $orderData['discount'],
                (float) $orderData['total_price'],
                $orderData['payment_method'],
                $paymentStatus,
                $orderData['receiver_name'],
                $orderData['phone'],
                $orderData['address'],
                $orderData['note'],
            ]);
            $orderId = (int) $conn->lastInsertId();

            $itemStmt = $conn->prepare(
                'INSERT INTO order_items (order_id, product_id, variant_id, product_name, color, storage, quantity, price)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $itemStmt->execute([
                    $orderId,
                    (int) $item['product_id'],
                    !empty($item['variant_id']) ? (int) $item['variant_id'] : null,
                    $item['name'],
                    $item['color'] ?? null,
                    $item['storage'] ?? null,
                    (int) $item['quantity'],
                    (float) $item['price'],
                ]);
            }

            $conn->commit();
            return $orderId;
        } catch (Throwable $exception) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $exception;
        }
    }

    public static function getByUserId(int $userId, ?string $status = null): array
    {
        $conn = connectDB();
        $sql = 'SELECT * FROM orders WHERE user_id = :user_id';
        $params = [':user_id' => $userId];
        if ($status !== null) {
            $sql .= ' AND status = :status';
            $params[':status'] = $status;
        }
        $sql .= ' ORDER BY id DESC';
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getById(int $orderId): ?array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT o.*, u.full_name AS customer_name, u.email AS customer_email
             FROM orders o
             LEFT JOIN users u ON u.id = o.user_id
             WHERE o.id = ?
             LIMIT 1'
        );
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        return $order ?: null;
    }

    public static function getByIdAndUserId(int $orderId, int $userId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$orderId, $userId]);
        return $stmt->fetch();
    }

    public static function updateStatus(int $orderId, string $status): bool
    {
        $allowed = ['pending', 'confirmed', 'shipping', 'delivered', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $conn = connectDB();
        if ($status === 'completed' || $status === 'delivered') {
            $stmt = $conn->prepare("UPDATE orders SET status = ?, payment_status = 'paid' WHERE id = ?");
        } else {
            $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
        }
        $stmt->execute([$status, $orderId]);

        return $stmt->rowCount() === 1;
    }

    public static function getItemsByOrderId(int $orderId): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT oi.*, p.thumbnail, p.slug, pv.sku AS variant_sku
             FROM order_items oi
             LEFT JOIN products p ON p.id = oi.product_id
             LEFT JOIN product_variants pv ON pv.id = oi.variant_id
             WHERE oi.order_id = ?
             ORDER BY oi.id ASC'
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function cancelByUserId(int $orderId, int $userId): bool
    {
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            $orderStmt = $conn->prepare('SELECT status FROM orders WHERE id = ? AND user_id = ? FOR UPDATE');
            $orderStmt->execute([$orderId, $userId]);
            $status = $orderStmt->fetchColumn();
            if ($status !== 'pending') {
                $conn->rollBack();
                return false;
            }

            $itemsStmt = $conn->prepare('SELECT product_id, variant_id, quantity FROM order_items WHERE order_id = ?');
            $itemsStmt->execute([$orderId]);
            $items = $itemsStmt->fetchAll();

            $cancel = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
            $cancel->execute([$orderId, $userId]);
            if ($cancel->rowCount() !== 1) {
                throw new RuntimeException('Không thể hủy đơn hàng.');
            }

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $variantId = (int) ($item['variant_id'] ?? 0);
                $quantity = (int) $item['quantity'];
                if ($variantId > 0) {
                    $restoreVariant = $conn->prepare('UPDATE product_variants SET stock = stock + ? WHERE id = ? AND product_id = ?');
                    $restoreVariant->execute([$quantity, $variantId, $productId]);
                    $sync = $conn->prepare(
                        'UPDATE products
                         SET stock = (SELECT COALESCE(SUM(stock), 0) FROM product_variants WHERE product_id = ?), sold = GREATEST(0, sold - ?)
                         WHERE id = ?'
                    );
                    $sync->execute([$productId, $quantity, $productId]);
                } else {
                    $restore = $conn->prepare('UPDATE products SET stock = stock + ?, sold = GREATEST(0, sold - ?) WHERE id = ?');
                    $restore->execute([$quantity, $quantity, $productId]);
                }
            }

            $conn->commit();
            return true;
        } catch (Throwable $exception) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $exception;
        }
    }
}
