<?php

require_once './models/User.php';

class AdminUserController
{
    public function list()
    {
        requireAdminAccess();
        $users = UserModel::getAll();
        $roles = UserModel::getRoles();
        $currentUserId = (int) ($_SESSION['user_id'] ?? 0);
        $csrfToken = csrfToken();
        $flash = pullFlashMessage('users');
        require_once './views/admin/users/list.php';
    }

    public function updateRole()
    {
        requireAdminAccess();

        if (!$this->isValidPostRequest()) {
            return;
        }

        $userId = filter_var(
            $_POST['user_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $roleId = normalizeUserRole($_POST['role_id'] ?? '');
        $currentAdminId = (int) ($_SESSION['user_id'] ?? 0);

        if (!$userId || $roleId === '') {
            $this->redirectWithMessage('error', 'Thông tin cập nhật vai trò không hợp lệ.');
        }

        if ((int) $userId === $currentAdminId) {
            $this->redirectWithMessage('error', 'Bạn không thể tự thay đổi vai trò của chính mình.');
        }

        $user = UserModel::getById($userId);
        if (!$user) {
            $this->redirectWithMessage('error', 'Không tìm thấy tài khoản cần cập nhật.');
        }

        if (!UserModel::roleExists($roleId)) {
            $this->redirectWithMessage('error', 'Vai trò được chọn không tồn tại.');
        }

        try {
            UserModel::updateRole($userId, $roleId, $currentAdminId);
            $this->redirectWithMessage(
                'success',
                'Đã đổi vai trò của ' . ($user['full_name'] ?: $user['email']) . ' thành ' . $roleId . '.'
            );
        } catch (Throwable $exception) {
            $this->redirectWithMessage('error', 'Không thể đổi vai trò. Vui lòng thử lại.');
        }
    }

    public function updateStatus()
    {
        requireAdminAccess();

        if (!$this->isValidPostRequest()) {
            return;
        }

        $userId = filter_var(
            $_POST['user_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $requestedStatus = (string) ($_POST['is_active'] ?? '');
        $currentAdminId = (int) ($_SESSION['user_id'] ?? 0);

        if (!$userId || !in_array($requestedStatus, ['0', '1'], true)) {
            $this->redirectWithMessage('error', 'Thông tin trạng thái tài khoản không hợp lệ.');
        }

        if ((int) $userId === $currentAdminId) {
            $this->redirectWithMessage('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
        }

        $user = UserModel::getById($userId);
        if (!$user) {
            $this->redirectWithMessage('error', 'Không tìm thấy tài khoản cần cập nhật.');
        }

        $isActive = (int) $requestedStatus;

        try {
            UserModel::updateActiveStatus($userId, $isActive, $currentAdminId);
            $this->redirectWithMessage(
                'success',
                ($isActive === 1 ? 'Đã mở khóa tài khoản ' : 'Đã khóa tài khoản ')
                    . ($user['full_name'] ?: $user['email']) . '.'
            );
        } catch (Throwable $exception) {
            $this->redirectWithMessage('error', 'Không thể cập nhật trạng thái tài khoản. Vui lòng thử lại.');
        }
    }

    private function isValidPostRequest()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirectWithMessage('error', 'Phương thức gửi dữ liệu không hợp lệ.');
        }

        if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->redirectWithMessage('error', 'Phiên làm việc đã hết hạn. Vui lòng thử lại.');
        }

        return true;
    }

    private function redirectWithMessage($type, $message)
    {
        setFlashMessage('users', $type, $message);
        header('Location: ' . BASE_URL_ADMIN . '?act=user-list');
        exit;
    }
}
