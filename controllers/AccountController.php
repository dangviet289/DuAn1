<?php

require_once './models/User.php';
require_once './models/Address.php';

class AccountController
{
    public function profile(): void
    {
        $this->requireLogin();
        $user = UserModel::getProfile((int) $_SESSION['user_id']);
        $addresses = Address::getByUserId((int) $_SESSION['user_id']);
        $accountFlash = pullFlashMessage('account');
        require './views/account.php';
    }

    public function updateProfile(): void
    {
        $this->requirePost();
        $this->requireLogin();
        $this->verifyCsrf();

        $username = strtolower(trim((string) ($_POST['username'] ?? '')));
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? '')));

        if (!preg_match('/^[a-z0-9._-]{3,30}$/', $username)) {
            $this->redirectWithError('Tên đăng nhập gồm 3–30 ký tự: chữ thường, số, dấu chấm, gạch ngang hoặc gạch dưới.');
        }
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
            $this->redirectWithError('Họ tên phải có từ 2 đến 100 ký tự.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirectWithError('Email không hợp lệ.');
        }
        if (!preg_match('/^0\d{9}$/', $phone)) {
            $this->redirectWithError('Số điện thoại phải gồm 10 chữ số và bắt đầu bằng 0.');
        }

        $userId = (int) $_SESSION['user_id'];
        if (UserModel::profileIdentityExists($username, $email, $phone, $userId)) {
            $this->redirectWithError('Tên đăng nhập, email hoặc số điện thoại đã được sử dụng.');
        }

        UserModel::updateProfile($userId, [
            'username' => $username,
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
        ]);
        $_SESSION['username'] = $fullName;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        setFlashMessage('account', 'success', 'Thông tin tài khoản đã được cập nhật.');
        $this->redirect();
    }

    public function updatePassword(): void
    {
        $this->requirePost();
        $this->requireLogin();
        $this->verifyCsrf();

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $storedPassword = UserModel::getPasswordHash((int) $_SESSION['user_id']);
        $currentIsValid = password_verify($currentPassword, $storedPassword)
            || ($storedPassword !== '' && hash_equals($storedPassword, $currentPassword));

        if (!$currentIsValid) {
            $this->redirectWithError('Mật khẩu hiện tại không đúng.');
        }
        if (strlen($newPassword) < 8) {
            $this->redirectWithError('Mật khẩu mới phải có ít nhất 8 ký tự.');
        }
        if ($newPassword !== $confirmPassword) {
            $this->redirectWithError('Xác nhận mật khẩu mới không khớp.');
        }

        UserModel::updatePassword((int) $_SESSION['user_id'], password_hash($newPassword, PASSWORD_DEFAULT));
        setFlashMessage('account', 'success', 'Mật khẩu đã được thay đổi.');
        $this->redirect();
    }

    public function saveAddress(): void
    {
        $this->requirePost();
        $this->requireLogin();
        $this->verifyCsrf();

        $data = [
            'id' => (int) ($_POST['address_id'] ?? 0),
            'receiver_name' => trim((string) ($_POST['receiver_name'] ?? '')),
            'phone' => preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? ''))),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'ward' => trim((string) ($_POST['ward'] ?? '')),
            'district' => trim((string) ($_POST['district'] ?? '')),
            'city' => trim((string) ($_POST['city'] ?? '')),
            'is_default' => !empty($_POST['is_default']),
        ];

        if (mb_strlen($data['receiver_name']) < 2 || !preg_match('/^0\d{9}$/', $data['phone'])) {
            $this->redirectWithError('Vui lòng nhập đúng tên người nhận và số điện thoại 10 chữ số.');
        }
        if ($data['address'] === '' || $data['ward'] === '' || $data['district'] === '' || $data['city'] === '') {
            $this->redirectWithError('Vui lòng nhập đầy đủ số nhà, phường/xã, quận/huyện và tỉnh/thành phố.');
        }

        Address::save((int) $_SESSION['user_id'], $data);
        setFlashMessage('account', 'success', $data['id'] > 0 ? 'Đã cập nhật địa chỉ.' : 'Đã thêm địa chỉ mới.');
        $this->redirect();
    }

    public function deleteAddress(): void
    {
        $this->requirePost();
        $this->requireLogin();
        $this->verifyCsrf();
        Address::deleteByUserId((int) ($_POST['address_id'] ?? 0), (int) $_SESSION['user_id']);
        setFlashMessage('account', 'success', 'Đã xóa địa chỉ.');
        $this->redirect();
    }

    private function requireLogin(): void
    {
        if (!isLoggedIn()) {
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }
    }

    private function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . BASE_URL . '?act=account');
            exit;
        }
    }

    private function verifyCsrf(): void
    {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->redirectWithError('Phiên làm việc đã hết hạn. Vui lòng thử lại.');
        }
    }

    private function redirectWithError(string $message): void
    {
        setFlashMessage('account', 'error', $message);
        $this->redirect();
    }

    private function redirect(): void
    {
        header('Location: ' . BASE_URL . '?act=account');
        exit;
    }
}
