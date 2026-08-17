<?php

class Review
{
    /**
     * Tạo đánh giá mới.
     */
    public static function create(int $orderId, int $productId, int $userId, int $rating, string $comment): bool
    {
        $rating = max(1, min(5, $rating));
        $conn = connectDB();
        $stmt = $conn->prepare(
            'INSERT INTO reviews (order_id, product_id, user_id, rating, comment)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)'
        );
        $stmt->execute([$orderId, $productId, $userId, $rating, $comment]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Lấy tất cả đánh giá theo product_id (cho trang chi tiết sản phẩm).
     */
    public static function getByProductId(int $productId): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT r.*, u.full_name AS customer_name
             FROM reviews r
             LEFT JOIN users u ON u.id = r.user_id
             WHERE r.product_id = ?
             ORDER BY r.created_at DESC'
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy tất cả đánh giá (cho admin).
     */
    public static function getAll(): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT r.*, u.full_name AS customer_name, p.name AS product_name, p.thumbnail AS product_thumbnail
             FROM reviews r
             LEFT JOIN users u ON u.id = r.user_id
             LEFT JOIN products p ON p.id = r.product_id
             ORDER BY r.created_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Kiểm tra user đã đánh giá sản phẩm trong đơn hàng chưa.
     */
    public static function hasReviewed(int $orderId, int $productId, int $userId): bool
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT COUNT(*) FROM reviews WHERE order_id = ? AND product_id = ? AND user_id = ?'
        );
        $stmt->execute([$orderId, $productId, $userId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Lấy đánh giá theo đơn hàng và user (để biết sản phẩm nào đã đánh giá).
     */
    public static function getByOrderAndUser(int $orderId, int $userId): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT * FROM reviews WHERE order_id = ? AND user_id = ?'
        );
        $stmt->execute([$orderId, $userId]);
        $reviews = $stmt->fetchAll();

        $indexed = [];
        foreach ($reviews as $review) {
            $indexed[(int) $review['product_id']] = $review;
        }
        return $indexed;
    }

    /**
     * Xóa đánh giá (admin).
     */
    public static function delete(int $reviewId): bool
    {
        $conn = connectDB();
        $stmt = $conn->prepare('DELETE FROM reviews WHERE id = ?');
        $stmt->execute([$reviewId]);
        return $stmt->rowCount() === 1;
    }

    /**
     * Lấy rating trung bình và tổng số đánh giá cho sản phẩm.
     */
    public static function getAverageRating(int $productId): array
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            'SELECT COALESCE(AVG(rating), 0) AS avg_rating, COUNT(*) AS review_count
             FROM reviews
             WHERE product_id = ?'
        );
        $stmt->execute([$productId]);
        $result = $stmt->fetch();
        return [
            'avg_rating' => round((float) $result['avg_rating'], 1),
            'review_count' => (int) $result['review_count'],
        ];
    }

    /**
     * Đếm tổng số đánh giá (cho admin stats).
     */
    public static function countAll(): int
    {
        $conn = connectDB();
        $stmt = $conn->prepare('SELECT COUNT(*) FROM reviews');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}
