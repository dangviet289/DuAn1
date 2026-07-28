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
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", DB_USERNAME, DB_PASSWORD);

        // cài đặt chế độ báo lỗi là xử lý ngoại lệ
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // cài đặt chế độ trả dữ liệu
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
        return $conn;
    } catch (PDOException $e) {
        debug("Connection failed: " . $e->getMessage());
    }
}