<?php
// Session đã được khởi tạo trong index.php

// ==== LOAD CONFIG ====
require_once dirname(dirname(__DIR__)) . '/commons/env.php';
require_once dirname(dirname(__DIR__)) . '/commons/function.php';

$errors = [];
$success = false;

$authError = $_SESSION['auth_error'] ?? null;
$authSuccess = $_SESSION['auth_success'] ?? null;
unset($_SESSION['auth_error'], $_SESSION['auth_success']);
if ($authError) {
    $errors[] = $authError;
}

if (($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = "Phiên làm việc đã hết hạn. Vui lòng tải lại trang.";
    } elseif (empty($username) || empty($password)) {
        $errors[] = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
    } else {
        try {
            $pdo = connectDB();

            $stmt = $pdo->prepare(
                "SELECT id, username, full_name, email, phone, password, role_id, is_active
                 FROM users
                 WHERE email = ? OR username = ? OR phone = ?
                 LIMIT 1"
            );
            $stmt->execute([$username, $username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $storedPassword = (string) ($user["password"] ?? "");
                $isValidPassword = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

                if ($isValidPassword) {
                    if ((int) ($user["is_active"] ?? 0) !== 1) {
                        $errors[] = "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.";
                    } else {
                        $role = normalizeUserRole($user["role_id"] ?? $user["role"] ?? 'customer');
                        $displayName = $user["full_name"] ?: $user["email"] ?: $username;

                        if (!password_verify($password, $storedPassword) || password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
                            $upgradeStmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                            $upgradeStmt->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
                        }

                        // Lưu thông tin đăng nhập vào session
                        session_regenerate_id(true);
                        $_SESSION["user_id"]  = $user["id"];
                        $_SESSION["username"] = $displayName;
                        $_SESSION["email"]    = $user["email"];
                        $_SESSION["phone"]    = $user["phone"] ?? '';
                        $_SESSION["role"]     = $role;

                        $success = true;

                        // ==== ĐIỀU HƯỚNG THEO VAI TRÒ ====
                        if ($role === "admin") {
                            header("Location: " . BASE_URL_ADMIN . "?act=product-list");
                            exit;
                        } elseif ($role === "staff") {
                            header("Location: " . BASE_URL . "?act=staff-dashboard");
                            exit;
                        } else {
                            $redirectAfterLogin = $_SESSION['redirect_after_login'] ?? BASE_URL;
                            unset($_SESSION['redirect_after_login']);
                            if (!str_starts_with($redirectAfterLogin, BASE_URL)) {
                                $redirectAfterLogin = BASE_URL;
                            }
                            header("Location: " . $redirectAfterLogin);
                            exit;
                        }
                    }
                }
            }

            if (!$success && empty($errors)) {
                $errors[] = "Tên đăng nhập hoặc mật khẩu không đúng.";
            }
        } catch (PDOException $e) {
            $errors[] = "Lỗi kết nối cơ sở dữ liệu.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập tài khoản - VietPhone</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS & Styling -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth-login.css?v=20260806">
</head>

<body>
    <!-- Animated backdrop blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <!-- Brand & Header -->
            <div class="login-header">
                <div class="login-brand">
                    <div class="brand-logo-glow">VP</div>
                    <span class="brand-text">VietPhone</span>
                </div>
                <h1>Đăng nhập</h1>
                <p>Chào mừng quay lại gian hàng của chúng tôi</p>
            </div>

            <!-- Alerts -->
            <?php if ($authSuccess) : ?>
                <div class="alert-wrap"><div class="custom-alert custom-alert-success"><span class="alert-icon">✓</span><div class="alert-content"><?= e($authSuccess) ?></div></div></div>
            <?php endif; ?>
            <?php if (!empty($errors)) : ?>
                <div class="alert-wrap">
                    <div class="custom-alert custom-alert-error">
                        <span class="alert-icon">✕</span>
                        <div class="alert-content">
                            <ul>
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" action="" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                
                <!-- Tên đăng nhập hoặc Email -->
                <div class="form-group">
                    <div class="form-control-wrapper">
                        <input type="text" id="username" name="username" placeholder=" " value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="username">
                        <label for="username">Tên đăng nhập hoặc Email</label>
                    </div>
                </div>

                <!-- Mật khẩu -->
                <div class="form-group password-container">
                    <div class="form-control-wrapper">
                        <input type="password" id="password" name="password" placeholder=" " required autocomplete="current-password">
                        <label for="password">Mật khẩu</label>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('password', this)" title="Hiện/Ẩn mật khẩu">
                            <!-- SVG Eye Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-open-icon"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <span>Đăng nhập</span>
                </button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <p>Chưa có tài khoản? <a href="<?= BASE_URL ?>?act=register">Đăng ký ngay</a></p>
            </div>
        </div>
    </div>

    <!-- Client-side Interactive JavaScript -->
    <script>
        // Toggle password view
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            
            // Toggle SVG icon representation
            if (isPassword) {
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-closed-icon"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;
            } else {
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-open-icon"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
            }
        }
    </script>
</body>

</html>
