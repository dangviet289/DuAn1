<?php

require_once './models/Product.php';
require_once './models/category.php';

class AdminProductController
{
    private const SPECIFICATION_FIELDS = [
        'screen', 'chip', 'ram', 'storage', 'camera', 'battery',
        'graphics', 'weight', 'os', 'ports',
    ];

    public function list()
    {
        requireAdminOrStaffAccess();
        $products = Product::getAll();
        require_once './views/admin/products/list.php';
    }

    public function showCreate()
    {
        requireAdminAccess();
        $categories = Category::getAll();
        $specificationFieldGroups = $this->specificationFieldGroups();
        $specificationValues = [];
        $variants = [[
            'id' => '', 'sku' => '', 'color' => '', 'storage' => '',
            'price' => '', 'stock' => 0, 'image_url' => '',
        ]];
        $productImages = getProductImageLibrary();
        $product = [];
        adminView('products/form.php', compact(
            'categories',
            'specificationFieldGroups',
            'specificationValues',
            'variants',
            'productImages',
            'product'
        ) + [
            'formMode' => 'create',
            'pageTitle' => 'Thêm sản phẩm mới',
            'formAction' => BASE_URL_ADMIN . '?act=product-store',
        ]);
    }

    public function store()
    {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL_ADMIN . '?act=product-create');
            exit;
        }

        try {
            $name = trim((string) ($_POST['name'] ?? ''));
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $description = trim((string) ($_POST['description'] ?? ''));
            $thumbnail = resolveProductThumbnail(
                $_POST['thumbnail_url'] ?? '',
                $_FILES['thumbnail'] ?? null
            );
            $variants = $this->variantsFromRequest($name);

            if ($name === '' || $categoryId <= 0 || $thumbnail === '' || $description === '') {
                throw new InvalidArgumentException('Vui lòng nhập đủ tên, loại, ảnh và mô tả sản phẩm.');
            }

            $minPrice = min(array_column($variants, 'price'));
            $totalStock = array_sum(array_column($variants, 'stock'));

            $productId = Product::create([
                'name' => $name,
                'slug' => null,
                'thumbnail' => $thumbnail,
                'price' => $minPrice,
                'sale_price' => null,
                'category_id' => $categoryId,
                'brand_id' => 1,
                'description' => $description,
                'stock' => $totalStock,
                'is_active' => 1,
                'is_featured' => 0,
            ]);

            if (!$productId) {
                throw new RuntimeException('Thêm sản phẩm thất bại, vui lòng thử lại.');
            }

            try {
                Product::replaceSpecifications($productId, $this->specificationsFromRequest());
                Product::syncVariants($productId, $variants);
            } catch (Throwable $exception) {
                Product::delete($productId);
                throw $exception;
            }

            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit;
        } catch (Throwable $exception) {
            http_response_code(422);
            die(e($exception->getMessage()));
        }
    }

    public function showEdit()
    {
        requireAdminAccess();
        $productId = (int) ($_GET['product_id'] ?? 0);
        $product = $productId > 0 ? Product::getById($productId) : false;

        if (!$product) {
            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit;
        }

        $categories = Category::getAll();
        $specificationValues = [];
        foreach (Product::getSpecifications($productId) as $specification) {
            $specificationValues[$specification['spec_name']] = $specification['spec_value'];
        }
        $specificationFieldGroups = $this->specificationFieldGroups();
        $variants = Product::getVariants($productId);
        if (!$variants) {
            $variants = [[
                'id' => '', 'sku' => '', 'color' => '', 'storage' => '',
                'price' => $product['price'] ?? '', 'stock' => $product['stock'] ?? 0,
                'image_url' => '',
            ]];
        }

        $productImages = getProductImageLibrary();
        adminView('products/edit.php', compact(
            'product',
            'categories',
            'specificationValues',
            'specificationFieldGroups',
            'variants',
            'productImages'
        ));
    }

    public function update()
    {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit;
        }

        try {
            $productId = (int) ($_POST['product_id'] ?? 0);
            $existingProduct = $productId > 0 ? Product::getById($productId) : false;
            if (!$existingProduct) {
                throw new InvalidArgumentException('Sản phẩm không tồn tại.');
            }

            $name = trim((string) ($_POST['name'] ?? ''));
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $description = trim((string) ($_POST['description'] ?? ''));
            $thumbnail = resolveProductThumbnail(
                $_POST['thumbnail_url'] ?? '',
                $_FILES['thumbnail'] ?? null,
                $existingProduct['thumbnail'] ?? null
            );
            $variants = $this->variantsFromRequest($name, $productId);

            if ($name === '' || $categoryId <= 0 || $thumbnail === '' || $description === '') {
                throw new InvalidArgumentException('Vui lòng nhập đủ tên, loại, ảnh và mô tả sản phẩm.');
            }

            $minPrice = min(array_column($variants, 'price'));
            $totalStock = array_sum(array_column($variants, 'stock'));

            Product::update($productId, [
                'name' => $name,
                'slug' => null,
                'thumbnail' => $thumbnail,
                'price' => $minPrice,
                'sale_price' => null,
                'category_id' => $categoryId,
                'brand_id' => (int) ($existingProduct['brand_id'] ?? 1),
                'description' => $description,
                'stock' => $totalStock,
                'is_active' => (int) ($existingProduct['is_active'] ?? 1),
                'is_featured' => (int) ($existingProduct['is_featured'] ?? 0),
            ]);

            Product::replaceSpecifications($productId, $this->specificationsFromRequest());
            Product::syncVariants($productId, $variants);

            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit;
        } catch (Throwable $exception) {
            http_response_code(422);
            die(e($exception->getMessage()));
        }
    }

    public function delete()
    {
        requireAdminAccess();
        $productId = (int) ($_GET['product_id'] ?? 0);
        if ($productId > 0) {
            Product::delete($productId);
        }
        header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
        exit;
    }

    private function variantsFromRequest(string $productName, ?int $productId = null): array
    {
        $posted = $_POST['variants'] ?? [];
        if (!is_array($posted)) {
            throw new InvalidArgumentException('Dữ liệu phiên bản không hợp lệ.');
        }

        $existingImages = [];
        if ($productId !== null && $productId > 0) {
            foreach (Product::getVariants($productId) as $existingVariant) {
                $existingImages[(int) $existingVariant['id']] = (string) ($existingVariant['image_url'] ?? '');
            }
        }

        $variants = [];
        $combinations = [];
        $skus = [];
        foreach ($posted as $index => $row) {
            if (!is_array($row)) {
                continue;
            }

            $color = trim((string) ($row['color'] ?? ''));
            $storage = trim((string) ($row['storage'] ?? ''));
            $priceRaw = trim((string) ($row['price'] ?? ''));
            $stockRaw = trim((string) ($row['stock'] ?? '0'));
            $sku = strtoupper(trim((string) ($row['sku'] ?? '')));
            $variantId = (int) ($row['id'] ?? 0);
            $selectedImageUrl = trim((string) ($row['image_url'] ?? ''));
            $uploadFile = $this->variantUploadFile($index);
            $existingImage = $existingImages[$variantId] ?? '';

            if ($uploadFile !== null) {
                $imageUrl = (string) resolveProductThumbnail('', $uploadFile, $existingImage !== '' ? $existingImage : null);
            } elseif ($selectedImageUrl !== '') {
                $imageUrl = (string) resolveProductThumbnail($selectedImageUrl, null, null);
            } else {
                $imageUrl = '';
            }

            if ($color === '' && $storage === '' && $priceRaw === '') {
                continue;
            }
            if ($color === '' || $storage === '' || $priceRaw === '') {
                throw new InvalidArgumentException('Mỗi phiên bản phải có đủ màu, dung lượng và giá.');
            }
            if (!is_numeric($priceRaw) || (float) $priceRaw <= 0) {
                throw new InvalidArgumentException('Giá phiên bản phải lớn hơn 0.');
            }
            if (!is_numeric($stockRaw) || (int) $stockRaw < 0) {
                throw new InvalidArgumentException('Tồn kho phiên bản không được âm.');
            }

            $combinationKey = mb_strtolower($color . '|' . $storage, 'UTF-8');
            if (isset($combinations[$combinationKey])) {
                throw new InvalidArgumentException("Bị trùng tổ hợp màu '$color' và dung lượng '$storage'.");
            }
            $combinations[$combinationKey] = true;

            if ($sku === '') {
                $sku = $this->makeSku($productName, $color, $storage, (int) $index);
            }
            if (mb_strlen($sku, 'UTF-8') > 100) {
                throw new InvalidArgumentException('SKU không được dài quá 100 ký tự.');
            }
            if (isset($skus[$sku])) {
                throw new InvalidArgumentException("SKU '$sku' đang bị trùng trong danh sách phiên bản.");
            }
            $skus[$sku] = true;

            $variants[] = [
                'id' => $variantId,
                'sku' => $sku,
                'color' => $color,
                'storage' => $storage,
                'price' => (float) $priceRaw,
                'stock' => (int) $stockRaw,
                'image_url' => $imageUrl,
            ];
        }

        if (!$variants) {
            throw new InvalidArgumentException('Vui lòng tạo ít nhất một phiên bản màu + dung lượng.');
        }

        return $variants;
    }

    private function variantUploadFile(int $index): ?array
    {
        $files = $_FILES['variants'] ?? null;
        if (!$files || !isset($files['name'][$index]['image'])) {
            return null;
        }

        if ((int) ($files['error'][$index]['image'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return [
            'name' => $files['name'][$index]['image'],
            'type' => $files['type'][$index]['image'],
            'tmp_name' => $files['tmp_name'][$index]['image'],
            'error' => $files['error'][$index]['image'],
            'size' => $files['size'][$index]['image'],
        ];
    }

    private function makeSku(string $name, string $color, string $storage, int $index): string
    {
        $raw = $name . '-' . $color . '-' . $storage;
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $raw) ?: $raw;
        $ascii = strtoupper(trim((string) preg_replace('/[^A-Z0-9]+/i', '-', $ascii), '-'));
        return substr($ascii, 0, 70) . '-' . ($index + 1);
    }

    private function specificationsFromRequest(): array
    {
        $posted = $_POST['specifications'] ?? [];
        if (!is_array($posted)) {
            return [];
        }

        $specifications = [];
        foreach (self::SPECIFICATION_FIELDS as $sortOrder => $field) {
            $value = trim((string) ($posted[$field] ?? ''));
            if ($value !== '') {
                $specifications[] = [
                    'spec_name' => $field,
                    'spec_value' => $value,
                    'sort_order' => $sortOrder + 1,
                ];
            }
        }
        return $specifications;
    }

    private function specificationFieldGroups(): array
    {
        return [
            'Thông số chung' => [
                'screen' => ['Màn hình', 'Ví dụ: 6.7 inch OLED hoặc 15.6 inch Full HD'],
                'chip' => ['Chip / CPU', 'Ví dụ: Apple A17 Pro hoặc Intel Core i5'],
                'ram' => ['RAM', 'Ví dụ: 8GB, 16GB DDR4'],
                'storage' => ['Bộ nhớ', 'Ví dụ: 256GB hoặc SSD 512GB'],
                'os' => ['Hệ điều hành', 'Ví dụ: iOS 17, Android 14, Windows 11'],
            ],
            'Dành cho Điện thoại' => [
                'camera' => ['Camera', 'Ví dụ: 48MP + 12MP + 12MP'],
                'battery' => ['Pin', 'Ví dụ: 4422 mAh, sạc nhanh 25W'],
            ],
            'Dành cho Laptop' => [
                'graphics' => ['Card đồ họa', 'Ví dụ: Intel Iris Xe hoặc RTX 4050'],
                'weight' => ['Khối lượng', 'Ví dụ: 1.24 kg'],
                'ports' => ['Cổng kết nối', 'Ví dụ: USB-C, HDMI, Thunderbolt 4'],
            ],
        ];
    }
}
