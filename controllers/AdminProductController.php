<?php

require_once './models/Product.php';
require_once './models/category.php';

class AdminProductController {
    
    public function list() {
        $products = Product::getAll();
        require_once './views/admin/products/list.php';
    }

    public function showCreate() {
        requireAdminAccess();
        $categories = Category::getAll();
        require_once './views/admin/products/create.php';
    }

    public function store() {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $categoryId = trim($_POST['category_id'] ?? '');
            $thumbnail = trim($_POST['thumbnail'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $salePrice = trim($_POST['sale_price'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($name === '' || $categoryId === '' || $thumbnail === '' || $price === '' || $salePrice === '' || $description === '') {
                die('Vui lòng điền đủ thông tin');
            }

            if (!is_numeric($categoryId) || !is_numeric($price) || !is_numeric($salePrice)) {
                die('Vui lòng nhập số hợp lệ cho loại, giá và giá sale');
            }

            $inserted = Product::create([
                'name'        => $name,
                'slug'        => null,
                'thumbnail'   => $thumbnail,
                'price'       => (float) $price,
                'sale_price'  => (float) $salePrice,
                'category_id' => (int) $categoryId,
                'brand_id'    => 1,
                'description' => $description,
                'stock'       => 0,
                'is_active'   => 1,
                'is_featured' => 0,
            ]);

            if (!$inserted) {
                die('Thêm sản phẩm thất bại, vui lòng thử lại');
            }

            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit();
        }
    }

    public function showEdit() {
        requireAdminAccess();
        $product_id = $_GET['product_id'] ?? null;
        if (!$product_id) {
            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit();
        }
        
        $product = Product::getById($product_id);
        if (!$product) {
            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit();
        }
        
        require_once './views/admin/products/edit.php';
    }

    public function update() {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product_id = $_POST['product_id'] ?? null;
            $name = $_POST['name'] ?? '';
            $type = $_POST['type'] ?? '';

            if (!$product_id || empty($name) || empty($type)) {
                die('Vui lòng điền đủ thông tin');
            }

            Product::update($product_id, $name, $type);
            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit();
        }
    }

    public function delete() {
        requireAdminAccess();
        $product_id = $_GET['product_id'] ?? null;
        if (!$product_id) {
            header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
            exit();
        }

        Product::delete($product_id);
        header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
        exit();
    }
}
