<?php

class AuthController
{
    /**
     * Hiển thị trang đăng nhập
     */
    public function showLogin()
    {
        require_once './views/auth/login.php';
    }

    /**
     * Xử lý đăng nhập
     */
    public function login()
    {
        require_once './views/auth/login.php';
    }

    /**
     * Hiển thị trang đăng ký
     */
    public function showRegister()
    {
        require_once './views/auth/register.php';
    }

    /**
     * Xử lý đăng ký
     */
    public function register()
    {
        require_once './views/auth/register.php';
    }

    /**
     * Đăng xuất
     */
    public function logout()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }
}
