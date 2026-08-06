<?php

class ContentController
{
    public function page(): void
    {
        $slug = trim((string) ($_GET['slug'] ?? ''));
        $pages = $this->pages();
        if (!isset($pages[$slug])) {
            http_response_code(404);
            $message = 'Trang thông tin bạn yêu cầu không tồn tại.';
            require './views/errors/404.php';
            return;
        }

        $page = $pages[$slug];
        require './views/content-page.php';
    }

    public function subscribeNewsletter(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            setFlashMessage('newsletter', 'error', 'Phiên làm việc đã hết hạn. Vui lòng thử lại.');
            $this->redirectHome();
        }

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlashMessage('newsletter', 'error', 'Vui lòng nhập một địa chỉ email hợp lệ.');
            $this->redirectHome();
        }

        try {
            $conn = connectDB();
            $stmt = $conn->prepare(
                'INSERT INTO newsletter_subscribers (email, is_active) VALUES (?, 1)
                 ON DUPLICATE KEY UPDATE is_active = 1'
            );
            $stmt->execute([$email]);
            setFlashMessage('newsletter', 'success', 'Đăng ký nhận tin thành công. Cảm ơn bạn!');
        } catch (Throwable $exception) {
            setFlashMessage('newsletter', 'error', 'Chưa thể đăng ký nhận tin. Vui lòng kiểm tra database đã được cập nhật.');
        }
        $this->redirectHome();
    }

    private function redirectHome(): void
    {
        header('Location: ' . BASE_URL . '#newsletter');
        exit;
    }

    private function pages(): array
    {
        return [
            'shipping' => [
                'title' => 'Chính sách giao hàng',
                'intro' => 'VietPhone giao hàng toàn quốc, minh bạch chi phí và thời gian dự kiến.',
                'sections' => [
                    ['Phạm vi giao hàng', 'Chúng tôi giao hàng tới các tỉnh, thành phố trên toàn quốc. Khu vực hải đảo hoặc vùng khó tiếp cận có thể cần thêm thời gian.'],
                    ['Thời gian giao', 'Giao tiêu chuẩn dự kiến 2–4 ngày. Giao nhanh dự kiến 1–2 ngày, tùy địa chỉ và tình trạng sản phẩm.'],
                    ['Phí vận chuyển', 'Đơn từ 300.000đ được miễn phí giao tiêu chuẩn. Giao nhanh có mức phí hiển thị rõ trước khi đặt hàng.'],
                ],
            ],
            'returns' => [
                'title' => 'Chính sách đổi trả',
                'intro' => 'Quy trình đổi trả rõ ràng nhằm bảo vệ quyền lợi khách hàng.',
                'sections' => [
                    ['Thời hạn', 'Yêu cầu đổi trả được tiếp nhận trong vòng 30 ngày kể từ khi nhận hàng, tùy điều kiện sản phẩm.'],
                    ['Điều kiện', 'Sản phẩm cần còn đầy đủ phụ kiện, hóa đơn và không hư hỏng do sử dụng sai hướng dẫn.'],
                    ['Cách yêu cầu', 'Liên hệ 1800.2044 hoặc support@vietphone.vn, cung cấp mã đơn và hình ảnh tình trạng sản phẩm.'],
                ],
            ],
            'payment' => [
                'title' => 'Hướng dẫn thanh toán',
                'intro' => 'Bạn có thể thanh toán khi nhận hàng hoặc chuyển khoản ngân hàng.',
                'sections' => [
                    ['Thanh toán COD', 'Kiểm tra thông tin kiện hàng và thanh toán trực tiếp cho nhân viên giao hàng.'],
                    ['Chuyển khoản', 'Thông tin tài khoản và nội dung chuyển khoản được hiển thị sau khi đơn hàng được tạo thành công.'],
                    ['Bảo mật', 'Không cung cấp mã OTP hoặc mật khẩu ngân hàng cho bất kỳ ai, kể cả người tự xưng là nhân viên VietPhone.'],
                ],
            ],
            'faq' => [
                'title' => 'Câu hỏi thường gặp',
                'intro' => 'Các câu trả lời nhanh về mua hàng, giao nhận và bảo hành.',
                'sections' => [
                    ['Tôi xem trạng thái đơn ở đâu?', 'Đăng nhập, mở menu tài khoản và chọn “Đơn hàng của tôi”.'],
                    ['Tôi có thể hủy đơn không?', 'Bạn có thể tự hủy đơn khi đơn vẫn ở trạng thái chờ xác nhận.'],
                    ['Tồn kho có được cập nhật ngay?', 'Tồn kho được kiểm tra lại và trừ trong cùng giao dịch khi đặt hàng thành công.'],
                ],
            ],
            'about' => ['title' => 'Giới thiệu VietPhone', 'intro' => 'VietPhone là cửa hàng công nghệ tập trung vào trải nghiệm mua sắm rõ ràng, nhanh chóng và đáng tin cậy.', 'sections' => [['Cam kết', 'Sản phẩm có thông tin minh bạch, giá bán rõ ràng và hỗ trợ sau bán hàng.'], ['Dịch vụ', 'Tư vấn sản phẩm, giao hàng toàn quốc, hỗ trợ đổi trả và theo dõi đơn trực tuyến.']]],
            'careers' => ['title' => 'Tuyển dụng', 'intro' => 'Cùng VietPhone xây dựng trải nghiệm bán lẻ công nghệ thân thiện.', 'sections' => [['Vị trí mở', 'Vui lòng gửi CV và vị trí quan tâm tới careers@vietphone.vn.'], ['Quy trình', 'Hồ sơ phù hợp sẽ được liên hệ để trao đổi và phỏng vấn. VietPhone không thu phí ứng viên.']]],
            'news' => ['title' => 'Tin tức & khuyến mãi', 'intro' => 'Các chương trình ưu đãi được cập nhật trực tiếp trên trang chủ và danh sách sản phẩm.', 'sections' => [['Ưu đãi hiện tại', 'Theo dõi sản phẩm nổi bật và sử dụng mã giảm giá hợp lệ tại giỏ hàng.'], ['Nhận thông báo', 'Đăng ký email ở cuối trang để nhận thông tin mới từ VietPhone.']]],
            'contact' => ['title' => 'Liên hệ VietPhone', 'intro' => 'Chúng tôi sẵn sàng hỗ trợ trong suốt quá trình mua hàng.', 'sections' => [['Tổng đài', '1800.2044 (7h30–22h00) · Khiếu nại: 1800.2063 (8h00–21h30).'], ['Email & địa chỉ', 'support@vietphone.vn · 123 Nguyễn Văn Cừ, Quận 5, TP.HCM.']]],
            'terms' => ['title' => 'Điều khoản sử dụng', 'intro' => 'Điều khoản áp dụng khi truy cập và mua hàng tại VietPhone.', 'sections' => [['Tài khoản', 'Khách hàng chịu trách nhiệm bảo mật thông tin đăng nhập và cung cấp thông tin đặt hàng chính xác.'], ['Đơn hàng', 'Đơn được xác nhận sau khi VietPhone kiểm tra tồn kho và liên hệ khi cần thiết.'], ['Giới hạn trách nhiệm', 'VietPhone xử lý khiếu nại theo pháp luật và chính sách được công bố tại website.']]],
            'privacy' => ['title' => 'Chính sách bảo mật', 'intro' => 'VietPhone chỉ thu thập dữ liệu cần thiết để vận hành tài khoản và hoàn tất đơn hàng.', 'sections' => [['Dữ liệu sử dụng', 'Tên, email, số điện thoại và địa chỉ được dùng cho xác thực, giao hàng và hỗ trợ.'], ['Bảo vệ dữ liệu', 'Mật khẩu được băm; biểu mẫu quan trọng có kiểm tra CSRF; kết nối thật cần được cấu hình HTTPS.'], ['Quyền của khách hàng', 'Bạn có thể cập nhật hồ sơ, địa chỉ và yêu cầu hỗ trợ về dữ liệu qua email support@vietphone.vn.']]],
            'sitemap' => ['title' => 'Sơ đồ website', 'intro' => 'Truy cập nhanh các khu vực chính của VietPhone.', 'sections' => [['Mua sắm', 'Trang chủ · Tất cả sản phẩm · Điện thoại · Laptop · Giỏ hàng.'], ['Tài khoản', 'Thông tin tài khoản · Sổ địa chỉ · Đơn hàng của tôi.'], ['Hỗ trợ', 'Giao hàng · Đổi trả · Thanh toán · Câu hỏi thường gặp · Liên hệ.']]],
        ];
    }
}
