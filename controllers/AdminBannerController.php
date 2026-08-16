<?php

require_once __DIR__ . '/../models/AdminBanner.php';

class AdminBannerController
{
    public function list()
    {
        $banners = AdminBanner::getAll();
        require_once __DIR__ . '/../views/admin/banners/list.php';
    }

    public function showDetail()
    {
        $bannerId = (int) ($_GET['id'] ?? 0);
        $banner = $bannerId > 0 ? AdminBanner::getById($bannerId) : null;

        if (!$banner) {
            header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
            exit();
        }

        // allow staff to view details (no admin check)
        $bannerImage = (string) ($banner['image'] ?? '');
        require_once __DIR__ . '/../views/admin/banners/detail.php';
    }

    public function showCreate()
    {
        requireAdminAccess();
        $bannerImages = getBannerImageLibrary();
        $currentImage = '';
        require_once __DIR__ . '/../views/admin/banners/create.php';
    }

    public function store()
    {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
            exit();
        }

        if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Phiên làm việc đã hết hạn. Vui lòng thử lại.');
        }

        $data = $this->bannerDataFromRequest();

        if ($data['image'] === '') {
            die('Vui lòng chọn ảnh banner từ thư viện, tải lên hoặc nhập URL.');
        }

        AdminBanner::create($data);
        header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
        exit();
    }

    public function showEdit()
    {
        requireAdminAccess();
        $bannerId = $_GET['id'] ?? null;
        if (!$bannerId) {
            header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
            exit();
        }

        $banner = AdminBanner::getById($bannerId);
        if (!$banner) {
            header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
            exit();
        }

        $bannerImages = getBannerImageLibrary();
        $currentImage = (string) ($banner['image'] ?? '');
        require_once __DIR__ . '/../views/admin/banners/edit.php';
    }

    public function update()
    {
        requireAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
            exit();
        }

        if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Phiên làm việc đã hết hạn. Vui lòng thử lại.');
        }

        $bannerId = $_POST['id'] ?? null;
        $data = $this->bannerDataFromRequest($this->existingBannerImage($bannerId));

        if (!$bannerId || $data['image'] === '') {
            die('Vui lòng chọn ảnh banner từ thư viện, tải lên hoặc nhập URL.');
        }

        AdminBanner::update($bannerId, $data);
        header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
        exit();
    }

    public function delete()
    {
        requireAdminAccess();
        $bannerId = $_GET['id'] ?? null;
        if (!$bannerId) {
            header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
            exit();
        }

        AdminBanner::delete($bannerId);
        header('Location: ' . BASE_URL_ADMIN . 'banners.php?act=list');
        exit();
    }

    private function existingBannerImage($bannerId): ?string
    {
        if (!$bannerId) {
            return null;
        }

        $banner = AdminBanner::getById($bannerId);
        return is_array($banner) ? ($banner['image'] ?? null) : null;
    }

    private function bannerDataFromRequest(?string $existingImage = null)
    {
        return [
            'image' => resolveBannerImage(
                $_POST['image'] ?? '',
                $_FILES['image_file'] ?? null,
                $existingImage
            ),
            'link' => trim((string) ($_POST['link'] ?? '')) ?: null,
            'title' => trim((string) ($_POST['title'] ?? '')) ?: null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'sort_order' => max(0, (int) ($_POST['sort_order'] ?? 0)),
        ];
    }
}
