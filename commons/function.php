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

function canAccessStaffPanel()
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