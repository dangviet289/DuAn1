<?php

// Hỗ trợ show bất kỳ data nào
function debug($data)
{
    echo "<pre>";

    print_r($data);

    die;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if (!function_exists('image_url')) {
    function image_url(?string $path, ?string $default = null): string
    {
        $path = trim((string) ($path ?? ''));

        if ($path === '') {
            if ($default !== null && $default !== '') {
                return rtrim(BASE_URL, '/') . '/' . ltrim($default, '/');
            }
            return rtrim(BASE_URL, '/') . '/assets/img/placeholder.png';
        }

        // Absolute URL (http/https)
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        // Protocol relative
        if (preg_match('#^//+#', $path)) {
            return $path;
        }

        // Already starts with BASE_URL
        if (str_starts_with($path, BASE_URL)) {
            return $path;
        }

        // Absolute path on server
        if (str_starts_with($path, '/')) {
            return rtrim(BASE_URL, '/') . $path;
        }

        // Relative path (uploads/...)
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

function isLoggedIn()
{
    return !empty($_SESSION['user_id']);
}

function normalizeUserRole($role)
{
    $role = strtolower(trim((string) ($role ?? 'guest')));
    return match ($role) {
        '1', 'admin' => 'admin',
        '2', 'staff' => 'staff',
        '3', 'customer' => 'customer',
        default => $role !== '' ? $role : 'guest',
    };
}

function currentUserRole()
{
    return normalizeUserRole($_SESSION['role'] ?? 'guest');
}

function isAdmin()
{
    return currentUserRole() === 'admin';
}

function isStaff()
{
    return currentUserRole() === 'staff';
}

function isCustomer()
{
    return currentUserRole() === 'customer';
}

function isAdminOrStaff()
{
    return isAdmin() || isStaff();
}

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token)
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    return is_string($token)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $token);
}

function setFlashMessage($key, $type, $message)
{
    $_SESSION['flash'][$key] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pullFlashMessage($key)
{
    $flash = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return $flash;
}

function storefrontComponent(string $component, array $data = []): void
{
    if ($data !== []) {
        extract($data, EXTR_SKIP);
    }

    require PATH_ROOT . 'views/components/' . $component . '.php';
}

function renderStorefrontPage(string $view, array $data = []): void
{
    if ($data !== []) {
        extract($data, EXTR_SKIP);
    }

    require PATH_ROOT . 'views/' . ltrim(str_replace('\\', '/', $view), '/');
}

function renderUserError(string $title, string $message, ?string $backUrl = null, ?string $backLabel = null): void
{
    if ($backUrl === null) {
        $backUrl = BASE_URL;
    }
    if ($backLabel === null) {
        $backLabel = 'Quay về trang chủ';
    }

    http_response_code(422);
    renderStorefrontPage('errors/general.php', compact('title', 'message', 'backUrl', 'backLabel'));
    exit;
}

function formatVnd($value)
{
    return number_format((float) $value, 0, ',', '.') . 'đ';
}

function formatDateTimeVi($value)
{
    if (empty($value)) {
        return '-';
    }
    $timestamp = strtotime((string) $value);
    return $timestamp ? date('H:i · d/m/Y', $timestamp) : (string) $value;
}

function orderStatusLabel($status)
{
    return [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'shipping' => 'Đang giao hàng',
        'delivered' => 'Đã giao hàng',
        'completed' => 'Đã hoàn thành',
        'cancelled' => 'Đã hủy',
    ][(string) $status] ?? 'Đang xử lý';
}

function paymentMethodLabel($method)
{
    return [
        'cod' => 'Thanh toán khi nhận hàng',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
        'momo' => 'Ví MoMo',
        'vnpay' => 'VNPay',
    ][(string) $method] ?? 'Chưa xác định';
}

function paymentStatusLabel($status)
{
    return [
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',
    ][(string) $status] ?? 'Chưa xác định';
}

function adminOrderStatusBadgeClass(string $status): string
{
    return match ($status) {
        'pending' => 'badge-pending',
        'cancelled' => 'badge-cancelled',
        default => 'badge-confirmed',
    };
}

function adminPaymentBadgeClass(string $status): string
{
    return match ($status) {
        'paid' => 'badge-paid',
        'unpaid' => 'badge-unpaid',
        default => 'badge-cancelled',
    };
}

function adminLayout(array $config = []): array
{
    static $layout = [
        'adminPageTitle' => 'VietPhone Admin',
        'adminExtraCss' => [],
        'adminUseBootstrap' => false,
        'adminFormPage' => false,
        'adminActiveNav' => '',
    ];

    if ($config !== []) {
        $layout = array_merge($layout, $config);
    }

    return $layout;
}

function adminComponent(string $component, array $config = []): void
{
    if ($config !== []) {
        adminLayout($config);
    }

    extract(adminLayout(), EXTR_SKIP);
    require PATH_ROOT . 'views/admin/components/' . $component . '.php';
}

function adminView(string $view, array $data = []): void
{
    if ($data !== []) {
        extract($data, EXTR_SKIP);
    }

    require PATH_ROOT . 'views/admin/' . ltrim(str_replace('\\', '/', $view), '/');
}

function getProductImageLibrary(): array
{
    return scanUploadImageLibrary('uploads/imageSanPham');
}

function getBannerImageLibrary(): array
{
    $items = [];
    foreach (['uploads/imageBanner', 'uploads/banners', 'uploads/imageSanPham'] as $directory) {
        foreach (scanUploadImageLibrary($directory) as $item) {
            $items[$item['url']] = $item;
        }
    }

    $library = array_values($items);
    usort($library, static fn($a, $b) => strcmp($a['name'], $b['name']));

    return $library;
}

function scanUploadImageLibrary(string $relativeDir): array
{
    $dir = PATH_ROOT . trim(str_replace('\\', '/', $relativeDir), '/') . '/';
    if (!is_dir($dir)) {
        return [];
    }

    $baseUrl = BASE_URL . trim(str_replace('\\', '/', $relativeDir), '/') . '/';
    $items = [];

    foreach (scandir($dir) ?: [] as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $path = $dir . $file;
        if (!is_file($path)) {
            continue;
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            continue;
        }

        $items[] = [
            'name' => $file,
            'url' => $baseUrl . rawurlencode($file),
            'folder' => basename(dirname($path)),
        ];
    }

    usort($items, static fn($a, $b) => strcmp($a['name'], $b['name']));

    return $items;
}

function isAllowedProductImageUrl(string $url): bool
{
    $url = trim($url);
    if ($url === '') {
        return false;
    }

    if (productImageUrlToLocalPath($url) !== null) {
        return true;
    }

    $allowedPrefixes = [
        BASE_URL . 'uploads/imageSanPham/',
        BASE_URL . 'uploads/products/',
    ];

    foreach ($allowedPrefixes as $prefix) {
        if (str_starts_with($url, $prefix)) {
            return true;
        }
    }

    return false;
}

function productImageUrlToLocalPath(string $url): ?string
{
    $url = trim($url);
    if ($url === '') {
        return null;
    }

    if (preg_match('#(?:^|/)uploads/(.+)$#i', $url, $matches)) {
        $relative = 'uploads/' . rawurldecode($matches[1]);

        return PATH_ROOT . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }

    if (str_starts_with($url, BASE_URL)) {
        $relative = ltrim(substr($url, strlen(BASE_URL)), '/');

        return PATH_ROOT . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }

    return null;
}

function normalizeProductImageUrl(?string $url): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }

    $localPath = productImageUrlToLocalPath($url);
    if ($localPath === null) {
        return $url;
    }

    $root = PATH_ROOT;
    $relative = ltrim(str_replace('\\', '/', $localPath), '/');
    $rootNorm = ltrim(str_replace('\\', '/', $root), '/');

    if (str_starts_with($relative, $rootNorm)) {
        $relative = ltrim(substr($relative, strlen($rootNorm)), '/');
    } elseif (preg_match('#uploads/(.+)$#i', $relative, $m)) {
        $relative = 'uploads/' . $m[1];
    }

    $parts = array_map('rawurlencode', explode('/', $relative));

    return BASE_URL . implode('/', $parts);
}

function isAvailableProductImageUrl(string $url): bool
{
    $url = trim($url);
    if ($url === '') {
        return false;
    }

    $localPath = productImageUrlToLocalPath($url);
    if ($localPath !== null) {
        return is_file($localPath);
    }

    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'HEAD',
            'timeout' => 4,
            'ignore_errors' => true,
            'user_agent' => 'VietPhone/1.0',
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $headers = @get_headers($url, true, $context);
    if (!$headers) {
        return false;
    }

    $statusLine = is_array($headers[0]) ? end($headers[0]) : $headers[0];

    return is_string($statusLine) && str_contains($statusLine, '200');
}

function filterAvailableProductImageUrls(array $urls): array
{
    $available = [];
    foreach ($urls as $url) {
        $url = normalizeProductImageUrl($url);
        if ($url === '' || in_array($url, $available, true)) {
            continue;
        }
        if (isAvailableProductImageUrl($url)) {
            $available[] = $url;
        }
    }

    return $available;
}

function isAllowedBannerImageUrl(string $url): bool
{
    $url = trim($url);
    if ($url === '') {
        return false;
    }

    $localPrefixes = [
        BASE_URL . 'uploads/imageBanner/',
        BASE_URL . 'uploads/banners/',
        BASE_URL . 'uploads/imageSanPham/',
        BASE_URL . 'uploads/products/',
    ];

    foreach ($localPrefixes as $prefix) {
        if (str_starts_with($url, $prefix)) {
            return true;
        }
    }

    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function uploadBannerImageFile($file, $existingPath = null)
{
    if (empty($file['name'])) {
        return $existingPath;
    }

    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return $existingPath;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        return $existingPath;
    }

    $uploadDir = PATH_ROOT . 'uploads/banners/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = uniqid('banner_', true) . '.' . $extension;
    $targetPath = $uploadDir . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $existingPath;
    }

    return BASE_URL . 'uploads/banners/' . $fileName;
}

function resolveBannerImage(?string $selectedUrl, ?array $uploadFile, ?string $existing = null): string
{
    $uploaded = uploadBannerImageFile($uploadFile ?? [], null);
    if (is_string($uploaded) && $uploaded !== '') {
        return $uploaded;
    }

    $selectedUrl = trim((string) $selectedUrl);
    if ($selectedUrl !== '' && isAllowedBannerImageUrl($selectedUrl)) {
        return $selectedUrl;
    }

    return (string) ($existing ?? '');
}

function resolveProductThumbnail(?string $selectedUrl, ?array $uploadFile, ?string $existing = null): string
{
    $selectedUrl = trim((string) $selectedUrl);
    if ($selectedUrl !== '' && isAllowedProductImageUrl($selectedUrl)) {
        return normalizeProductImageUrl($selectedUrl);
    }

    $uploaded = uploadImageFile($uploadFile ?? [], $existing);
    if ($uploaded !== null && $uploaded !== '') {
        return normalizeProductImageUrl($uploaded);
    }

    return normalizeProductImageUrl((string) ($existing ?? ''));
}

function normalizeProductVariants(array $variants): array
{
    return array_values(array_map(static function (array $variant): array {
        $variant['color'] = trim((string) ($variant['color'] ?? ''));
        $variant['storage'] = trim((string) ($variant['storage'] ?? ''));
        $variant['image_url'] = normalizeProductImageUrl($variant['image_url'] ?? '');

        return $variant;
    }, $variants));
}

function pickInitialProductVariant(array $variants): ?array
{
    foreach ($variants as $variant) {
        if ((int) ($variant['stock'] ?? 0) > 0) {
            return $variant;
        }
    }

    return $variants[0] ?? null;
}

function buildProductDetailGallery(array $product, array $images, array $variants): array
{
    $galleryImages = [];

    $appendImage = static function (?string $url) use (&$galleryImages): void {
        $normalized = normalizeProductImageUrl($url ?? '');
        if ($normalized !== '' && !in_array($normalized, $galleryImages, true)) {
            $galleryImages[] = $normalized;
        }
    };

    $appendImage($product['thumbnail'] ?? '');
    foreach ($images as $image) {
        $appendImage($image['image_url'] ?? '');
    }
    foreach ($variants as $variant) {
        $appendImage($variant['image_url'] ?? '');
    }

    $galleryImages = filterAvailableProductImageUrls($galleryImages);
    if (!$galleryImages) {
        $appendImage($product['thumbnail'] ?? '');
    }

    return $galleryImages;
}

function resolveVariantDisplayImage(array $variant, array $product, array $galleryImages = []): string
{
    $variantImage = normalizeProductImageUrl($variant['image_url'] ?? '');
    if ($variantImage !== '' && isAvailableProductImageUrl($variantImage)) {
        return $variantImage;
    }

    foreach ($galleryImages as $galleryImage) {
        if ($galleryImage !== '') {
            return $galleryImage;
        }
    }

    return normalizeProductImageUrl($product['thumbnail'] ?? '');
}

function extractProductVariantOptions(array $variants): array
{
    $colors = [];
    $storages = [];

    foreach ($variants as $variant) {
        $color = $variant['color'] ?? '';
        $storage = $variant['storage'] ?? '';
        if ($color !== '' && !in_array($color, $colors, true)) {
            $colors[] = $color;
        }
        if ($storage !== '' && !in_array($storage, $storages, true)) {
            $storages[] = $storage;
        }
    }

    return [
        'colors' => $colors,
        'storages' => $storages,
    ];
}

function buildProductColorOptions(array $product, array $variants, ?array $initialVariant): array
{
    $variantOptions = extractProductVariantOptions($variants);
    $defaultThumb = normalizeProductImageUrl($product['thumbnail'] ?? '');
    $preferredStorage = trim((string) ($initialVariant['storage'] ?? ''));
    $colorOptions = [];

    foreach ($variantOptions['colors'] as $color) {
        $colorVariants = array_values(array_filter(
            $variants,
            static fn(array $variant): bool => ($variant['color'] ?? '') === $color
        ));
        $image = $defaultThumb;

        foreach ($colorVariants as $colorVariant) {
            if ($preferredStorage !== '' && ($colorVariant['storage'] ?? '') !== $preferredStorage) {
                continue;
            }
            $variantImage = normalizeProductImageUrl($colorVariant['image_url'] ?? '');
            if ($variantImage !== '' && isAvailableProductImageUrl($variantImage)) {
                $image = $variantImage;
                break;
            }
        }

        if ($image === $defaultThumb) {
            foreach ($colorVariants as $colorVariant) {
                $variantImage = normalizeProductImageUrl($colorVariant['image_url'] ?? '');
                if ($variantImage !== '' && isAvailableProductImageUrl($variantImage)) {
                    $image = $variantImage;
                    break;
                }
            }
        }

        $colorOptions[] = [
            'color' => $color,
            'image' => $image,
            'variants' => $colorVariants,
        ];
    }

    return $colorOptions;
}

function enrichVariantsForDetailJs(array $variants, array $product, array $galleryImages): array
{
    return array_map(static function (array $variant) use ($product, $galleryImages): array {
        $variant['display_image'] = resolveVariantDisplayImage($variant, $product, $galleryImages);

        return $variant;
    }, $variants);
}

function categoryHomeIconSvg(string $slug): string
{
    $icons = [
        'dien-thoai' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <rect x="7" y="2.5" width="10" height="19" rx="2.2"></rect>
    <line x1="11" y1="18.5" x2="13" y2="18.5"></line>
    <line x1="11" y1="5.5" x2="13" y2="5.5"></line>
</svg>
SVG,
        'laptop' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <rect x="3" y="5" width="18" height="11" rx="1.8"></rect>
    <path d="M2 18h20"></path>
    <path d="M8 18v1.8h8V18"></path>
</svg>
SVG,
    ];

    return $icons[$slug] ?? <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
</svg>
SVG;
}

function resolveCategoryHomeIcon(string $slug, ?string $imageUrl = null): string
{
    $knownSlugs = ['dien-thoai', 'laptop'];
    if (in_array($slug, $knownSlugs, true)) {
        return categoryHomeIconSvg($slug);
    }

    $imageUrl = trim((string) $imageUrl);
    if ($imageUrl !== '') {
        $normalized = normalizeProductImageUrl($imageUrl);
        if ($normalized !== '' && isAvailableProductImageUrl($normalized)) {
            return '<img class="category-icon-image" src="' . e($normalized) . '" alt="">';
        }
    }

    return categoryHomeIconSvg($slug);
}

function discountPercent($price, $salePrice)
{
    $price = (float) $price;
    $salePrice = (float) $salePrice;

    if ($price <= 0 || $salePrice <= 0 || $salePrice >= $price) {
        return 0;
    }

    return (int) round((($price - $salePrice) / $price) * 100);
}

/**
 * Đồng bộ trạng thái và vai trò của tài khoản ở mỗi request.
 * Nhờ đó tài khoản vừa bị khóa sẽ bị đăng xuất và role mới có hiệu lực ngay.
 */
function refreshAuthenticatedUser()
{
    if (!isLoggedIn()) {
        return;
    }

    $conn = connectDB();
    $stmt = $conn->prepare(
        'SELECT id, username, full_name, email, phone, role_id, is_active
         FROM users
         WHERE id = ?
         LIMIT 1'
    );
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || (int) ($user['is_active'] ?? 0) !== 1) {
        unset(
            $_SESSION['user_id'],
            $_SESSION['username'],
            $_SESSION['email'],
            $_SESSION['phone'],
            $_SESSION['role']
        );
        session_regenerate_id(true);
        $_SESSION['auth_error'] = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.';

        header('Location: ' . BASE_URL . '?act=login');
        exit;
    }

    $_SESSION['username'] = $user['full_name'] ?: $user['email'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['phone'] = $user['phone'] ?? '';
    $_SESSION['role'] = normalizeUserRole($user['role_id']);
}

function requireAdminOrStaffAccess()
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '?act=login');
        exit;
    }

    if (!isAdminOrStaff()) {
        denyAccess('Bạn không có quyền truy cập.');
    }
}

function requireAdminAccess()
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '?act=login');
        exit;
    }

    if (!isAdmin()) {
        denyAccess('Bạn không có quyền truy cập.');
    }
}

function denyAccess(string $message = 'Bạn không có quyền truy cập.'): void
{
    setFlashMessage('access', 'error', $message);

    if (isStaff()) {
        header('Location: ' . BASE_URL . '?act=staff-dashboard');
        exit;
    }

    if (isLoggedIn()) {
        header('Location: ' . BASE_URL);
        exit;
    }

    header('Location: ' . BASE_URL . '?act=login');
    exit;
}

function uploadImageFile($file, $existingPath = null)
{
    if (empty($file['name'])) {
        return $existingPath;
    }

    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return $existingPath;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        return $existingPath;
    }

    $uploadDir = PATH_ROOT . 'uploads/products/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = uniqid('product_', true) . '.' . $extension;
    $targetPath = $uploadDir . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $existingPath;
    }

    return BASE_URL . 'uploads/products/' . $fileName;
}

// Kết nối CSDL qua PDO
function connectDB() {
    // Kết nối CSDL
    $host = DB_HOST;
    $port = DB_PORT;
    $dbname = DB_NAME;

    try {
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", DB_USERNAME, DB_PASSWORD);

        // cài đặt chế độ báo lỗi là xử lý ngoại lệ
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // cài đặt chế độ trả dữ liệu
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
        return $conn;
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra cấu hình máy chủ.');
    }
}
