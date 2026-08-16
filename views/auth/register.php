<?php
// Session đã được khởi tạo trong index.php

// ==== LOAD CONFIG ====
require_once dirname(dirname(__DIR__)) . '/commons/env.php';
require_once dirname(dirname(__DIR__)) . '/commons/function.php';

// Nếu đã đăng nhập, chuyển hướng về trang chủ
if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL);
    exit;
}

$errors = [];
$success = false;

if (($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST") {
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $username = strtolower(trim($_POST["username"] ?? ""));
    $phone = preg_replace('/\s+/', '', trim($_POST["phone"] ?? ""));
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Validation
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = "Phiên làm việc đã hết hạn. Vui lòng tải lại trang.";
    }
    if (empty($fullname)) {
        $errors[] = "Vui lòng nhập họ và tên.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Vui lòng nhập email hợp lệ.";
    }
    if (!preg_match('/^[a-z0-9._-]{3,30}$/', $username)) {
        $errors[] = "Tên đăng nhập gồm 3–30 ký tự: chữ thường, số, dấu chấm, gạch ngang hoặc gạch dưới.";
    }
    if (!preg_match('/^0\d{9}$/', $phone)) {
        $errors[] = "Số điện thoại phải gồm 10 chữ số và bắt đầu bằng 0.";
    }
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Mật khẩu xác nhận không trùng khớp.";
    }

    if (empty($errors)) {
        try {
            $pdo = connectDB();

            // Kiểm tra thông tin định danh đã tồn tại
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ? OR phone = ? LIMIT 1");
            $checkStmt->execute([$email, $username, $phone]);

            if ($checkStmt->rowCount() > 0) {
                $errors[] = "Email, tên đăng nhập hoặc số điện thoại đã được sử dụng.";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // Insert user
                $insertStmt = $pdo->prepare("INSERT INTO users (username, full_name, email, password, phone, role_id, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $insertStmt->execute([$username, $fullname, $email, $hashed_password, $phone, 'customer']);

                $_SESSION['auth_success'] = "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
                header('Location: ' . BASE_URL . '?act=login');
                exit;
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
    <title>Đăng ký tài khoản - VietPhone</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS & Styling -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth-register.css?v=20260806">
</head>

<body>
    <!-- Animated backdrop blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="register-container">
        <div class="register-card">
            <!-- Brand & Header -->
            <div class="register-header">
                <div class="register-brand">
                    <div class="brand-logo-glow">VP</div>
                    <span class="brand-text">VietPhone</span>
                </div>
                <h1>Đăng ký</h1>
                <p>Tạo tài khoản để khám phá thế giới công nghệ</p>
            </div>

            <!-- Alerts -->
            <?php if ($success) : ?>
                <div class="alert-wrap">
                    <div class="custom-alert custom-alert-success">
                        <span class="alert-icon">✓</span>
                        <div class="alert-content">
                            <strong>Đăng ký tài khoản thành công! Bạn có thể đăng nhập ngay.</strong>
                        </div>
                    </div>
                </div>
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
            <form method="POST" action="" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                
                <!-- Họ & Tên -->
                <div class="form-group">
                    <div class="form-control-wrapper">
                        <input type="text" id="fullname" name="fullname" placeholder=" " value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" required autocomplete="name">
                        <label for="fullname">Họ và tên</label>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <div class="form-control-wrapper">
                        <input type="email" id="email" name="email" placeholder=" " value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email">
                        <label for="email">Email</label>
                    </div>
                </div>

                <!-- Tên đăng nhập -->
                <div class="form-group">
                    <div class="form-control-wrapper">
                        <input type="text" id="username" name="username" placeholder=" " value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="username">
                        <label for="username">Tên đăng nhập</label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-control-wrapper">
                        <input type="tel" id="phone" name="phone" placeholder=" " value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required inputmode="numeric" autocomplete="tel">
                        <label for="phone">Số điện thoại</label>
                    </div>
                </div>

                <!-- Mật khẩu -->
                <div class="form-group password-container">
                    <div class="form-control-wrapper">
                        <input type="password" id="password" name="password" placeholder=" " required autocomplete="new-password">
                        <label for="password">Mật khẩu</label>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('password', this)" title="Hiện/Ẩn mật khẩu">
                            <!-- SVG Eye Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-open-icon"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                    <!-- Strength meter -->
                    <div class="strength-meter">
                        <div class="strength-bar" id="bar-1"></div>
                        <div class="strength-bar" id="bar-2"></div>
                        <div class="strength-bar" id="bar-3"></div>
                    </div>
                    <span class="strength-text" id="strength-label"></span>
                </div>

                <!-- Xác nhận mật khẩu -->
                <div class="form-group password-container">
                    <div class="form-control-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder=" " required autocomplete="new-password">
                        <label for="confirm_password">Xác nhận mật khẩu</label>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('confirm_password', this)" title="Hiện/Ẩn mật khẩu">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-open-icon"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <span>Đăng ký tài khoản</span>
                </button>
            </form>

            <!-- Footer -->
            <div class="register-footer">
                <p>Đã có tài khoản? <a href="<?= BASE_URL ?>?act=login">Đăng nhập ngay</a></p>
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

        // Live Password Strength Meter
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const bars = [
            document.getElementById('bar-1'),
            document.getElementById('bar-2'),
            document.getElementById('bar-3')
        ];
        const strengthLabel = document.getElementById('strength-label');

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let score = 0;
            
            if (val.length >= 6) score++;
            if (/[A-Z]/.test(val) || /[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            // Clear strengths
            bars.forEach(bar => bar.style.backgroundColor = 'transparent');

            if (val.length === 0) {
                strengthLabel.textContent = '';
                return;
            }

            if (score === 1) {
                bars[0].style.backgroundColor = 'var(--coral)'; // Red
                strengthLabel.textContent = 'Mật khẩu yếu';
                strengthLabel.style.color = 'var(--coral)';
            } else if (score === 2) {
                bars[0].style.backgroundColor = '#fb923c'; // Amber Orange
                bars[1].style.backgroundColor = '#fb923c';
                strengthLabel.textContent = 'Mật khẩu trung bình';
                strengthLabel.style.color = '#fb923c';
            } else if (score === 3) {
                bars[0].style.backgroundColor = 'var(--mint)'; // Emerald Green
                bars[1].style.backgroundColor = 'var(--mint)';
                bars[2].style.backgroundColor = 'var(--mint)';
                strengthLabel.textContent = 'Mật khẩu mạnh';
                strengthLabel.style.color = 'var(--mint)';
            }
        });

        // Real-time client-side checks for passwords matching
        confirmInput.addEventListener('input', () => {
            if (confirmInput.value === passwordInput.value && passwordInput.value.length > 0) {
                confirmInput.style.borderColor = 'var(--mint)';
                confirmInput.style.boxShadow = '0 0 0 4px rgba(16, 185, 129, 0.15)';
            } else if (confirmInput.value.length > 0) {
                confirmInput.style.borderColor = 'var(--coral)';
                confirmInput.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.15)';
            } else {
                confirmInput.style.borderColor = 'var(--line)';
                confirmInput.style.boxShadow = 'none';
            }
        });
    </script>
</body>

</html>
