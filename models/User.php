<?php

class UserModel
{
    public static function getProfile(int $id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT id, username, full_name, email, phone, avatar, role_id, is_active, created_at
             FROM users WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getPasswordHash(int $id): string
    {
        $conn = connectDB();
        $stmt = $conn->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return (string) $stmt->fetchColumn();
    }

    public static function profileIdentityExists(string $username, string $email, string $phone, int $ignoreId): bool
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT 1 FROM users
             WHERE id <> ? AND (username = ? OR email = ? OR (phone IS NOT NULL AND phone = ?))
             LIMIT 1'
        );
        $stmt->execute([$ignoreId, $username, $email, $phone]);
        return (bool) $stmt->fetchColumn();
    }

    public static function updateProfile(int $id, array $data): bool
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'UPDATE users SET username = ?, full_name = ?, email = ?, phone = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['username'], $data['full_name'], $data['email'], $data['phone'], $id,
        ]);
    }

    public static function updatePassword(int $id, string $passwordHash): bool
    {
        $conn = connectDB();
        $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([$passwordHash, $id]);
    }

    public static function getAll()
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT u.*, r.name AS role_name
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             ORDER BY u.id DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getById($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getRoles()
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT id, name
             FROM roles
             ORDER BY CASE id
                 WHEN 'customer' THEN 1
                 WHEN 'staff' THEN 2
                 WHEN 'admin' THEN 3
                 ELSE 4
             END, name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function roleExists($roleId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare('SELECT 1 FROM roles WHERE id = ? LIMIT 1');
        $stmt->execute([$roleId]);

        return (bool) $stmt->fetchColumn();
    }

    public static function updateRole($userId, $roleId, $currentAdminId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'UPDATE users
             SET role_id = ?
             WHERE id = ? AND id <> ?'
        );

        return $stmt->execute([$roleId, $userId, $currentAdminId]);
    }

    public static function updateActiveStatus($userId, $isActive, $currentAdminId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'UPDATE users
             SET is_active = ?
             WHERE id = ? AND id <> ?'
        );

        return $stmt->execute([(int) $isActive, $userId, $currentAdminId]);
    }
}
