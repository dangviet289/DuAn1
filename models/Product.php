<?php

class Product
{
    // Lấy toàn bộ sản phẩm
    public static function getAll()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("
            SELECT p.*, p.id AS product_id, c.name AS type 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Top 5 sản phẩm mới nhất (còn hoạt động)
    public static function getTop5Latest()
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT * FROM products
             WHERE is_active = 1
             ORDER BY created_at DESC
             LIMIT 5"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Sản phẩm nổi bật, dùng cho trang chủ
    public static function getFeatured($limit = 8)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT * FROM products
             WHERE is_featured = 1 AND is_active = 1
             ORDER BY created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy 1 sản phẩm theo id
    public static function getById($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("
            SELECT p.*, p.id AS product_id, p.category_id AS type 
            FROM products p 
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Lấy 1 sản phẩm theo slug, dùng cho trang chi tiết sản phẩm
    public static function getBySlug($slug)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT
                p.*,
                c.name AS category_name,
                c.slug AS category_slug,
                b.name AS brand_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.slug = ? AND p.is_active = 1
             LIMIT 1"
        );
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    // Danh sách sản phẩm theo danh mục
    public static function getByCategory($categoryId, $sort = 'newest')
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT
                p.*,
                c.name AS category_name,
                c.slug AS category_slug,
                b.name AS brand_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.category_id = ? AND p.is_active = 1
             ORDER BY " . self::catalogOrder($sort)
        );
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public static function getCatalog($featuredOnly = false, $sort = 'newest', $search = '')
    {
        $conn = connectDB();
        $where = 'p.is_active = 1';

        if ($featuredOnly) {
            $where .= ' AND p.is_featured = 1';
        }

        $params = [];
        if (!empty($search)) {
            $where .= ' AND (p.name LIKE :search OR p.description LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        $stmt = $conn->prepare(
            "SELECT
                p.*,
                c.name AS category_name,
                c.slug AS category_slug,
                b.name AS brand_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE $where
             ORDER BY " . self::catalogOrder($sort)
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getImages($productId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT id, product_id, image_url, sort_order
             FROM product_images
             WHERE product_id = ?
             ORDER BY sort_order ASC, id ASC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public static function getSpecifications($productId)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT id, product_id, spec_name, spec_value, sort_order
             FROM product_specifications
             WHERE product_id = ?
             ORDER BY sort_order ASC, id ASC"
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public static function replaceSpecifications($productId, $specifications)
    {
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            $deleteStmt = $conn->prepare(
                'DELETE FROM product_specifications WHERE product_id = ?'
            );
            $deleteStmt->execute([(int) $productId]);

            if (!empty($specifications)) {
                $insertStmt = $conn->prepare(
                    'INSERT INTO product_specifications
                        (product_id, spec_name, spec_value, sort_order)
                     VALUES (?, ?, ?, ?)'
                );

                foreach ($specifications as $specification) {
                    $insertStmt->execute([
                        (int) $productId,
                        $specification['spec_name'],
                        $specification['spec_value'],
                        (int) $specification['sort_order'],
                    ]);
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

    public static function getVariants($productId)
    {
        $conn = connectDB();
        $cols = 'id, product_id, sku, color, storage, price, stock';
        // Detect if image_url column exists to remain compatible with older schemas
        try {
            $hasImage = (bool) $conn->query("SHOW COLUMNS FROM product_variants LIKE 'image_url'")->fetchColumn();
        } catch (Throwable $e) {
            $hasImage = false;
        }

        if ($hasImage) {
            $cols .= ', image_url';
        }

        $sql = "SELECT $cols FROM product_variants WHERE product_id = ? ORDER BY price ASC, id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$productId]);
        return normalizeProductVariants($stmt->fetchAll());
    }

    public static function getVariantById($variantId, $productId = null)
    {
        $conn = connectDB();
        $cols = 'id, product_id, sku, color, storage, price, stock';
        try {
            $hasImage = (bool) $conn->query("SHOW COLUMNS FROM product_variants LIKE 'image_url'")->fetchColumn();
        } catch (Throwable $e) {
            $hasImage = false;
        }
        if ($hasImage) {
            $cols .= ', image_url';
        }

        $sql = "SELECT $cols FROM product_variants WHERE id = :variant_id";
        $params = [':variant_id' => (int) $variantId];

        if ($productId !== null) {
            $sql .= ' AND product_id = :product_id';
            $params[':product_id'] = (int) $productId;
        }

        $sql .= ' LIMIT 1';
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public static function decreaseVariantStock($variantId, $quantity)
    {
        $quantity = max(1, (int) $quantity);
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            $findStmt = $conn->prepare('SELECT product_id FROM product_variants WHERE id = ? LIMIT 1');
            $findStmt->execute([(int) $variantId]);
            $productId = (int) $findStmt->fetchColumn();
            if ($productId <= 0) {
                $conn->rollBack();
                return false;
            }

            $updateStmt = $conn->prepare(
                'UPDATE product_variants SET stock = stock - ? WHERE id = ? AND stock >= ?'
            );
            $updateStmt->execute([$quantity, (int) $variantId, $quantity]);
            if ($updateStmt->rowCount() !== 1) {
                $conn->rollBack();
                return false;
            }

            $syncStmt = $conn->prepare(
                'UPDATE products SET stock = (SELECT COALESCE(SUM(stock), 0) FROM product_variants WHERE product_id = ?) WHERE id = ?'
            );
            $syncStmt->execute([$productId, $productId]);
            $conn->commit();
            return true;
        } catch (Throwable $exception) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Đồng bộ các tổ hợp màu + dung lượng của sản phẩm.
     * Giá và tồn kho của sản phẩm cha được lấy từ các biến thể.
     */
    public static function syncVariants($productId, array $variants)
    {
        $conn = connectDB();
        $conn->beginTransaction();

        try {
            $existingStmt = $conn->prepare('SELECT id FROM product_variants WHERE product_id = ?');
            $existingStmt->execute([(int) $productId]);
            $existingIds = array_map('intval', $existingStmt->fetchAll(PDO::FETCH_COLUMN));
            $submittedExistingIds = [];
            foreach ($variants as $variant) {
                $candidateId = (int) ($variant['id'] ?? 0);
                if ($candidateId > 0 && in_array($candidateId, $existingIds, true)) {
                    $submittedExistingIds[] = $candidateId;
                }
            }
            $removedIds = array_values(array_diff($existingIds, $submittedExistingIds));
            if ($removedIds) {
                $placeholders = implode(',', array_fill(0, count($removedIds), '?'));
                $deleteStmt = $conn->prepare(
                    "DELETE FROM product_variants WHERE product_id = ? AND id IN ($placeholders)"
                );
                $deleteStmt->execute(array_merge([(int) $productId], $removedIds));
            }

            $keptIds = [];
            // Check whether the image_url column exists to support older DB schemas
            try {
                $hasImage = (bool) $conn->query("SHOW COLUMNS FROM product_variants LIKE 'image_url'")->fetchColumn();
            } catch (Throwable $e) {
                $hasImage = false;
            }

            if ($hasImage) {
                $insertStmt = $conn->prepare(
                    'INSERT INTO product_variants (product_id, sku, color, storage, price, stock, image_url)
                     VALUES (:product_id, :sku, :color, :storage, :price, :stock, :image_url)'
                );
                $updateStmt = $conn->prepare(
                    'UPDATE product_variants SET
                        sku = :sku, color = :color, storage = :storage, price = :price, stock = :stock, image_url = :image_url
                     WHERE id = :id AND product_id = :product_id'
                );
            } else {
                $insertStmt = $conn->prepare(
                    'INSERT INTO product_variants (product_id, sku, color, storage, price, stock)
                     VALUES (:product_id, :sku, :color, :storage, :price, :stock)'
                );
                $updateStmt = $conn->prepare(
                    'UPDATE product_variants SET
                        sku = :sku, color = :color, storage = :storage, price = :price, stock = :stock
                     WHERE id = :id AND product_id = :product_id'
                );
            }

            foreach ($variants as $variant) {
                $variantId = (int) ($variant['id'] ?? 0);
                $baseParams = [
                    ':product_id' => (int) $productId,
                    ':sku' => $variant['sku'],
                    ':color' => $variant['color'],
                    ':storage' => $variant['storage'],
                    ':price' => (float) $variant['price'],
                    ':stock' => (int) $variant['stock'],
                ];

                if (!empty($hasImage)) {
                    $baseParams[':image_url'] = ($variant['image_url'] ?? '') !== '' ? $variant['image_url'] : null;
                }

                if ($variantId > 0 && in_array($variantId, $existingIds, true)) {
                    $execParams = [':id' => $variantId] + $baseParams;
                    $updateStmt->execute($execParams);
                    $keptIds[] = $variantId;
                } else {
                    $insertStmt->execute($baseParams);
                    $keptIds[] = (int) $conn->lastInsertId();
                }
            }

            $summaryStmt = $conn->prepare(
                'SELECT MIN(price) AS min_price, COALESCE(SUM(stock), 0) AS total_stock
                 FROM product_variants WHERE product_id = ?'
            );
            $summaryStmt->execute([(int) $productId]);
            $summary = $summaryStmt->fetch();

            $productStmt = $conn->prepare(
                'UPDATE products SET price = ?, sale_price = NULL, stock = ? WHERE id = ?'
            );
            $productStmt->execute([
                (float) ($summary['min_price'] ?? 0),
                (int) ($summary['total_stock'] ?? 0),
                (int) $productId,
            ]);

            $conn->commit();
            return true;
        } catch (Throwable $exception) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $exception;
        }
    }

    public static function getRelated($categoryId, $excludedProductId, $limit = 4)
    {
        $conn = connectDB();
        $stmt = $conn->prepare(
            "SELECT
                p.*,
                c.name AS category_name,
                c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = :category_id
               AND p.id <> :product_id
               AND p.is_active = 1
             ORDER BY p.is_featured DESC, p.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':category_id', (int) $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':product_id', (int) $excludedProductId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, (int) $limit), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private static function catalogOrder($sort)
    {
        $effectivePrice = "CASE
            WHEN p.sale_price IS NOT NULL
                AND p.sale_price > 0
                AND p.sale_price < p.price
            THEN p.sale_price
            ELSE p.price
        END";

        if ($sort === 'price-asc') {
            return $effectivePrice . ' ASC, p.id DESC';
        }

        if ($sort === 'price-desc') {
            return $effectivePrice . ' DESC, p.id DESC';
        }

        return 'p.created_at DESC, p.id DESC';
    }

    // Tạo sản phẩm mới
    public static function create($data, $type = null)
    {
        if (!is_array($data)) {
            $name = $data;
            $data = [
                'name'        => $name,
                'slug'        => self::helperCreateSlug($name),
                'price'       => 0,
                'category_id' => $type,
                'brand_id'    => 1,
            ];
        }

        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = self::makeUniqueSlug($data['name']);
        } else if (!empty($data['slug'])) {
            $data['slug'] = self::makeUniqueSlug($data['slug']);
        }

        $conn = connectDB();

        $includeId = false;
        if (!isset($data['id'])) {
            $columnStmt = $conn->query("SHOW COLUMNS FROM products LIKE 'id'");
            $column = $columnStmt->fetch(PDO::FETCH_ASSOC);
            if ($column && stripos($column['Extra'] ?? '', 'auto_increment') === false) {
                $idStmt = $conn->query('SELECT MAX(id) AS max_id FROM products');
                $maxId = $idStmt->fetchColumn();
                $data['id'] = $maxId ? (int) $maxId + 1 : 1;
                $includeId = true;
            }
        } elseif (!empty($data['id'])) {
            $includeId = true;
        }

        $columns = [
            'name',
            'slug',
            'thumbnail',
            'price',
            'sale_price',
            'category_id',
            'brand_id',
            'description',
            'stock',
            'is_active',
            'is_featured',
        ];
        $params = [
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':thumbnail'   => $data['thumbnail'] ?? null,
            ':price'       => $data['price'] ?? 0,
            ':sale_price'  => $data['sale_price'] ?? null,
            ':category_id' => $data['category_id'] ?? null,
            ':brand_id'    => $data['brand_id'] ?? 1,
            ':description' => $data['description'] ?? null,
            ':stock'       => $data['stock'] ?? 0,
            ':is_active'   => $data['is_active'] ?? 1,
            ':is_featured' => $data['is_featured'] ?? 0,
        ];

        if ($includeId) {
            array_unshift($columns, 'id');
            $params = array_merge([':id' => $data['id']], $params);
        }

        $columnList = implode(', ', $columns);
        $placeholders = implode(', ', array_map(fn($col) => ':' . $col, $columns));

        $stmt = $conn->prepare(
            "INSERT INTO products ($columnList) VALUES ($placeholders)"
        );

        if (!$stmt->execute($params)) {
            return false;
        }

        return $includeId ? (int) $data['id'] : (int) $conn->lastInsertId();
    }

    // Cập nhật sản phẩm
    public static function update($id, $data = null, $type = null)
    {
        if (!is_array($data)) {
            $name = $data;
            $data = [
                'name'        => $name,
                'slug'        => self::makeUniqueSlug($name, $id),
                'price'       => 0,
                'category_id' => $type,
                'brand_id'    => 1,
            ];
        }

        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = self::makeUniqueSlug($data['name'], $id);
        } else if (!empty($data['slug'])) {
            $data['slug'] = self::makeUniqueSlug($data['slug'], $id);
        }

        $conn = connectDB();
        $stmt = $conn->prepare(
            "UPDATE products SET
                name = :name,
                slug = :slug,
                thumbnail = :thumbnail,
                price = :price,
                sale_price = :sale_price,
                category_id = :category_id,
                brand_id = :brand_id,
                description = :description,
                stock = :stock,
                is_active = :is_active,
                is_featured = :is_featured
             WHERE id = :id"
        );

        return $stmt->execute([
            ':id'          => $id,
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':thumbnail'   => $data['thumbnail'] ?? null,
            ':price'       => $data['price'] ?? 0,
            ':sale_price'  => $data['sale_price'] ?? null,
            ':category_id' => $data['category_id'] ?? null,
            ':brand_id'    => $data['brand_id'] ?? 1,
            ':description' => $data['description'] ?? null,
            ':stock'       => $data['stock'] ?? 0,
            ':is_active'   => $data['is_active'] ?? 1,
            ':is_featured' => $data['is_featured'] ?? 0,
        ]);
    }

    public static function makeUniqueSlug($str, $ignoreId = null)
    {
        $baseSlug = self::helperCreateSlug($str);
        if ($baseSlug === '') {
            $baseSlug = 'san-pham';
        }
        $slug = $baseSlug;
        $conn = connectDB();
        $counter = 1;

        while (true) {
            $sql = "SELECT id FROM products WHERE slug = ?";
            $params = [$slug];
            if ($ignoreId) {
                $sql .= " AND id <> ?";
                $params[] = (int) $ignoreId;
            }
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            if (!$stmt->fetch()) {
                break;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        return $slug;
    }

    private static function helperCreateSlug($str) {
        $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
        $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
        $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
        $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
        $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
        $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
        $str = preg_replace("/(đ)/", 'd', $str);
        $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
        $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
        $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
        $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
        $str = preg_replace("/(Ù|Ú|Ụ|Ủ|U|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
        $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
        $str = preg_replace("/(Đ)/", 'D', $str);
        $str = strtolower(trim($str));
        $str = preg_replace('/[^a-z0-9-]+/', '-', $str);
        return trim(preg_replace('/-+/', '-', $str), '-');
    }

    // Xóa sản phẩm
    public static function delete($id)
    {
        $conn = connectDB();
        try {
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            return $stmt->execute([(int) $id]);
        } catch (PDOException $exception) {
            // Sản phẩm đã phát sinh đơn hàng thì giữ lịch sử và chuyển sang ngừng bán.
            if ((string) $exception->getCode() !== '23000') {
                throw $exception;
            }
            $stmt = $conn->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
            return $stmt->execute([(int) $id]);
        }
    }
}
