<?php

require_once './models/Product.php';
require_once './models/category.php';
require_once './models/Review.php';

class ProductController
{
    // Trang tất cả sp / sp nổi bật
    public function index()
    {
        $filters = $this->extractFilters();
        $categories = Category::getActiveParents();
        $products = Product::getFilteredCatalog($filters);
        $category = null;
        $pageTitle = !empty($filters['search']) 
            ? 'Tìm kiếm: "' . htmlspecialchars($filters['search']) . '"' 
            : ($filters['featured'] ? 'Sản phẩm nổi bật' : 'Tất cả sản phẩm');

        require './views/products/list.php';
    }

    // Trang danh sách theo danh mục
    public function category()
    {
        $slug = trim((string) ($_GET['slug'] ?? ''));
        $category = $slug !== '' ? Category::getBySlug($slug) : false;

        if (!$category) {
            $this->notFound('Không tìm thấy danh mục bạn yêu cầu.');
            return;
        }

        $filters = $this->extractFilters();
        $filters['category_id'] = $category['id'];

        $categories = Category::getActiveParents();
        $products = Product::getFilteredCatalog($filters);
        $pageTitle = $category['name'];

        require './views/products/list.php';
    }

    private function extractFilters()
    {
        $sort = $_GET['sort'] ?? 'newest';
        $allowedSorts = ['newest', 'price-asc', 'price-desc'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        return [
            'sort'        => $sort,
            'search'      => trim((string) ($_GET['search'] ?? '')),
            'featured'    => ($_GET['featured'] ?? '') === '1',
            'price_range' => trim((string) ($_GET['price_range'] ?? '')),
            'price_min'   => ($_GET['price_min'] ?? '') !== '' ? (float) $_GET['price_min'] : null,
            'price_max'   => ($_GET['price_max'] ?? '') !== '' ? (float) $_GET['price_max'] : null,
            'ram'         => trim((string) ($_GET['ram'] ?? '')),
            'storage'     => trim((string) ($_GET['storage'] ?? '')),
            'in_stock'    => ($_GET['in_stock'] ?? '') === '1',
        ];
    }

    // chi tiết sp
    public function detail()
    {
        $slug = trim((string) ($_GET['slug'] ?? ''));
        $product = $slug !== '' ? Product::getBySlug($slug) : false;

        if (!$product) {
            $this->notFound('Không tìm thấy sản phẩm bạn yêu cầu.');
            return;
        }

        $categories = Category::getActiveParents();
        $images = Product::getImages($product['id']);
        $specifications = Product::getSpecifications($product['id']);
        $variants = Product::getVariants($product['id']);
        $relatedProducts = Product::getRelated($product['category_id'], $product['id'], 4);
        $reviews = Review::getByProductId($product['id']);
        $ratingStats = Review::getAverageRating($product['id']);
        if ($ratingStats['review_count'] > 0) {
            $product['rating'] = $ratingStats['avg_rating'];
            $product['review_count'] = $ratingStats['review_count'];
        }

        require './views/products/detail.php';
    }

    private function notFound($message)
    {
        http_response_code(404);
        $categories = Category::getActiveParents();
        require './views/errors/404.php';
    }
}
