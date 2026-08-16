<?php

class Address
{
    public static function getByUserId(int $userId): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT id, user_id, receiver_name, phone, address, ward, district, city, is_default
             FROM addresses
             WHERE user_id = ?
             ORDER BY is_default DESC, id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getDefaultByUserId(int $userId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT id, user_id, receiver_name, phone, address, ward, district, city, is_default
             FROM addresses
             WHERE user_id = ?
             ORDER BY is_default DESC, id DESC
             LIMIT 1'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public static function save(int $userId, array $data): bool
    {
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            $addressId = (int) ($data['id'] ?? 0);
            $isDefault = !empty($data['is_default']);

            if ($isDefault) {
                $reset = $conn->prepare('UPDATE addresses SET is_default = 0 WHERE user_id = ?');
                $reset->execute([$userId]);
            }

            if ($addressId > 0) {
                $stmt = $conn->prepare(
                    'UPDATE addresses
                     SET receiver_name = ?, phone = ?, address = ?, ward = ?, district = ?, city = ?, is_default = ?
                     WHERE id = ? AND user_id = ?'
                );
                $stmt->execute([
                    $data['receiver_name'], $data['phone'], $data['address'],
                    $data['ward'], $data['district'], $data['city'],
                    $isDefault ? 1 : 0, $addressId, $userId,
                ]);
                if ($stmt->rowCount() === 0) {
                    $exists = $conn->prepare('SELECT 1 FROM addresses WHERE id = ? AND user_id = ?');
                    $exists->execute([$addressId, $userId]);
                    if (!$exists->fetchColumn()) {
                        throw new RuntimeException('Địa chỉ không tồn tại.');
                    }
                }
            } else {
                $countStmt = $conn->prepare('SELECT COUNT(*) FROM addresses WHERE user_id = ?');
                $countStmt->execute([$userId]);
                if ((int) $countStmt->fetchColumn() === 0) {
                    $isDefault = true;
                }

                $stmt = $conn->prepare(
                    'INSERT INTO addresses (user_id, receiver_name, phone, address, ward, district, city, is_default)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $userId, $data['receiver_name'], $data['phone'], $data['address'],
                    $data['ward'], $data['district'], $data['city'], $isDefault ? 1 : 0,
                ]);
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

    public static function deleteByUserId(int $addressId, int $userId): bool
    {
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            $find = $conn->prepare('SELECT is_default FROM addresses WHERE id = ? AND user_id = ? FOR UPDATE');
            $find->execute([$addressId, $userId]);
            $wasDefault = $find->fetchColumn();
            if ($wasDefault === false) {
                $conn->rollBack();
                return false;
            }

            $delete = $conn->prepare('DELETE FROM addresses WHERE id = ? AND user_id = ?');
            $delete->execute([$addressId, $userId]);

            if ((int) $wasDefault === 1) {
                $fallback = $conn->prepare(
                    'UPDATE addresses SET is_default = 1
                     WHERE id = (SELECT id FROM (SELECT id FROM addresses WHERE user_id = ? ORDER BY id DESC LIMIT 1) AS latest)'
                );
                $fallback->execute([$userId]);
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
