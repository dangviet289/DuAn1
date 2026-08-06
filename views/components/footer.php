<?php $newsletterFlash = pullFlashMessage('newsletter'); ?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/components-footer.css?v=20260806">

<footer class="site-footer">
    <div class="site-footer__inner">
        <div>
            <h4>Tổng đài hỗ trợ miễn phí</h4>
            <div class="site-footer__hotline">
                Mua hàng - bảo hành <a href="tel:18002044">1800.2044</a> (7h30 - 22h00)<br>
                Khiếu nại <a href="tel:18002063">1800.2063</a> (8h00 - 21h30)
            </div>

            <h4>Phương thức thanh toán</h4>
            <div class="site-footer__payment">
                <span>Pay</span><span>VNPAY</span><span>momo</span><span>QR</span><span>K+</span>
            </div>
            <div class="site-footer__payment">
                <span>ZaloPay</span><span>Payoo</span>
            </div>
        </div>

        <div>
            <h4>Hỗ trợ khách hàng</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=shipping">Tìm hiểu về chính sách giao hàng</a></li>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=returns">Chính sách đổi trả</a></li>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=payment">Hướng dẫn thanh toán</a></li>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=faq">Câu hỏi thường gặp</a></li>
            </ul>
        </div>

        <div>
            <h4>Thông tin công ty</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=about">Giới thiệu VietPhone</a></li>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=careers">Tuyển dụng</a></li>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=news">Tin tức khuyến mãi</a></li>
                <li><a href="<?= BASE_URL ?>?act=page&amp;slug=contact">Liên hệ hợp tác</a></li>
            </ul>

            <div class="site-footer__social" aria-label="Mạng xã hội">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">i</a>
                <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="Youtube">▶</a>
            </div>
        </div>

        <div>
            <h4>Đăng ký nhận tin</h4>
            <div class="site-footer__promo" id="newsletter">
                <div class="site-footer__promo-title">Nhận ngay voucher 10%</div>
                <div class="site-footer__promo-note">Voucher sẽ được gửi sau 24 giờ, chỉ áp dụng cho khách hàng mới.</div>
                <?php if ($newsletterFlash) : ?><div class="site-footer__promo-flash <?= e($newsletterFlash['type']) ?>"><?= e($newsletterFlash['message']) ?></div><?php endif; ?>
                <form method="post" action="<?= BASE_URL ?>?act=newsletter-subscribe">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="email" name="email" placeholder="Nhập email của bạn" required autocomplete="email">
                    <button type="submit">Đăng ký ngay</button>
                </form>
            </div>

            <div class="site-footer__app">
                <div class="site-footer__qr">QR</div>
                <div class="site-footer__stores">
                    <div>App Store</div>
                    <div>Google Play</div>
                </div>
            </div>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="row">© 2026 VietPhone. Mọi quyền được bảo lưu.</div>
        <div class="row"><a href="<?= BASE_URL ?>?act=page&amp;slug=terms">Điều khoản sử dụng</a> · <a href="<?= BASE_URL ?>?act=page&amp;slug=privacy">Chính sách bảo mật</a> · <a href="<?= BASE_URL ?>?act=page&amp;slug=sitemap">Sitemap</a></div>
    </div>

    <div class="site-footer__company">
        Công ty TNHH VietPhone - Địa chỉ: 123 Nguyễn Văn Cừ, Quận 5, TP.HCM<br>
        MST: 0123456789 - Email: support@vietphone.vn
    </div>

    <div class="site-footer__certs">
        <span>Đã đăng ký bộ công thương</span>
        <span>Bảo mật SSL</span>
        <span>Hỗ trợ 24/7</span>
    </div>
</footer>
