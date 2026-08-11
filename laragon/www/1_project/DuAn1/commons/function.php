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

function isLoggedIn()
{
    return !empty($_SESSION['user_id']);
}

function normalizeUserRole($role)
{
    return strtolower(trim((string) ($role ?? 'guest')));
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
        'completed' => 'Đã giao hàng',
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
        return $selectedUrl;
    }

    $uploaded = uploadImageFile($uploadFile ?? [], $existing);
    if ($uploaded !== null && $uploaded !== '') {
        return $uploaded;
    }

    return (string) ($existing ?? '');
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
        header('Location: ' . BASE_URL);
        exit;
    }
}

function requireAdminAccess()
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '?act=login');
        exit;
    }

    if (!isAdmin()) {
        header('Location: ' . BASE_URL_ADMIN . '?act=product-list');
        exit;
    }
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
