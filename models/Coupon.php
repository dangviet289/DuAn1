<?php

class Coupon
{
    public static function getAll()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM coupons ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getById($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM coupons WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    private static function hasColumn($conn, $column)
    {
        $stmt = $conn->prepare("SHOW COLUMNS FROM coupons LIKE ?");
        $stmt->execute([$column]);
        return $stmt->rowCount() > 0;
    }

    public static function create($data)
    {
        $conn = connectDB();
        $startDate = $data['start_date'] ?? null;
        $endDate = $data['end_date'] ?? null;

        if (self::hasColumn($conn, 'start_date') && self::hasColumn($conn, 'end_date')) {
            $stmt = $conn->prepare(
                "INSERT INTO coupons (code, type, value, min_order_value, max_discount, quantity, used, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            return $stmt->execute([
                $data['code'] ?? '',
                $data['type'] ?? 'percent',
                $data['value'] ?? 0,
                $data['min_order_value'] ?? 0,
                $data['max_discount'] ?? null,
                $data['quantity'] ?? 0,
                $data['used'] ?? 0,
                $startDate,
                $endDate,
                $data['is_active'] ?? 1,
            ]);
        }

        $stmt = $conn->prepare(
            "INSERT INTO coupons (code, type, value, min_order_value, max_discount, quantity, used, expired_at, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data['code'] ?? '',
            $data['type'] ?? 'percent',
            $data['value'] ?? 0,
            $data['min_order_value'] ?? 0,
            $data['max_discount'] ?? null,
            $data['quantity'] ?? 0,
            $data['used'] ?? 0,
            $endDate,
            $data['is_active'] ?? 1,
        ]);
    }

    public static function update($id, $data)
    {
        $conn = connectDB();
        $startDate = $data['start_date'] ?? null;
        $endDate = $data['end_date'] ?? null;

        if (self::hasColumn($conn, 'start_date') && self::hasColumn($conn, 'end_date')) {
            $stmt = $conn->prepare(
                "UPDATE coupons SET code = ?, type = ?, value = ?, min_order_value = ?, max_discount = ?, quantity = ?, used = ?, start_date = ?, end_date = ?, is_active = ? WHERE id = ?"
            );

            return $stmt->execute([
                $data['code'] ?? '',
                $data['type'] ?? 'percent',
                $data['value'] ?? 0,
                $data['min_order_value'] ?? 0,
                $data['max_discount'] ?? null,
                $data['quantity'] ?? 0,
                $data['used'] ?? 0,
                $startDate,
                $endDate,
                $data['is_active'] ?? 1,
                $id,
            ]);
        }

        $stmt = $conn->prepare(
            "UPDATE coupons SET code = ?, type = ?, value = ?, min_order_value = ?, max_discount = ?, quantity = ?, used = ?, expired_at = ?, is_active = ? WHERE id = ?"
        );

        return $stmt->execute([
            $data['code'] ?? '',
            $data['type'] ?? 'percent',
            $data['value'] ?? 0,
            $data['min_order_value'] ?? 0,
            $data['max_discount'] ?? null,
            $data['quantity'] ?? 0,
            $data['used'] ?? 0,
            $endDate,
            $data['is_active'] ?? 1,
            $id,
        ]);
    }

    public static function delete($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("DELETE FROM coupons WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
