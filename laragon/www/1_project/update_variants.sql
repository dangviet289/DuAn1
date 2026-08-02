-- Chỉ chạy file này khi đang dùng database cũ và không muốn import lại project_1.sql.
USE `du_an1`;

CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `sku` varchar(100) NOT NULL,
  `color` varchar(100) NOT NULL,
  `storage` varchar(50) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `stock` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm khóa chống trùng một tổ hợp màu + dung lượng trong cùng sản phẩm.
SET @has_variant_combo_index = (
  SELECT COUNT(*) FROM information_schema.statistics
  WHERE table_schema = DATABASE()
    AND table_name = 'product_variants'
    AND index_name = 'uq_product_color_storage'
);
SET @sql = IF(
  @has_variant_combo_index = 0,
  'ALTER TABLE product_variants ADD UNIQUE KEY uq_product_color_storage (product_id, color, storage)',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Bổ sung thông tin biến thể vào chi tiết đơn hàng nếu database cũ chưa có.
SET @has_variant_id = (
  SELECT COUNT(*) FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'order_items' AND column_name = 'variant_id'
);
SET @sql = IF(@has_variant_id = 0,
  'ALTER TABLE order_items ADD COLUMN variant_id int NULL AFTER product_id', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_color = (
  SELECT COUNT(*) FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'order_items' AND column_name = 'color'
);
SET @sql = IF(@has_color = 0,
  'ALTER TABLE order_items ADD COLUMN color varchar(100) NULL AFTER product_name', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_storage = (
  SELECT COUNT(*) FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'order_items' AND column_name = 'storage'
);
SET @sql = IF(@has_storage = 0,
  'ALTER TABLE order_items ADD COLUMN storage varchar(50) NULL AFTER color', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Đồng bộ giá thấp nhất và tổng tồn kho từ bảng biến thể sang sản phẩm cha.
UPDATE products p
JOIN (
  SELECT product_id, MIN(price) AS min_price, SUM(stock) AS total_stock
  FROM product_variants
  GROUP BY product_id
) v ON v.product_id = p.id
SET p.price = v.min_price,
    p.sale_price = NULL,
    p.stock = v.total_stock;
