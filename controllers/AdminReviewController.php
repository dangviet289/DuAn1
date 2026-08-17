<?php

require_once './models/Review.php';
require_once './models/Order.php';

class AdminReviewController
{
    public function list(): void
    {
        requireAdminOrStaffAccess();
        $reviews = Review::getAll();
        $reviewFlash = pullFlashMessage('reviews');
        require_once './views/admin/reviews/list.php';
    }

    public function delete(): void
    {
        requireAdminOrStaffAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->reviewListUrl());
            exit;
        }

        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlashMessage('reviews', 'error', 'Phiên làm việc không hợp lệ. Vui lòng thử lại.');
            header('Location: ' . $this->reviewListUrl());
            exit;
        }

        $reviewId = (int) ($_POST['review_id'] ?? 0);
        if ($reviewId > 0 && Review::delete($reviewId)) {
            setFlashMessage('reviews', 'success', 'Đã xóa đánh giá #' . $reviewId . '.');
        } else {
            setFlashMessage('reviews', 'error', 'Không thể xóa đánh giá.');
        }

        header('Location: ' . $this->reviewListUrl());
        exit;
    }

    private function reviewListUrl(): string
    {
        return isStaff()
            ? BASE_URL . '?act=staff-reviews'
            : BASE_URL_ADMIN . '?act=review-list';
    }
}
