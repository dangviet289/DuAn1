<?php $newsletterFlash = pullFlashMessage('newsletter'); ?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/components-footer.css?v=20260806">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/widget-contact.css?v=20260808">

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

<!-- ===== WIDGET LIÊN HỆ CỐ ĐỊNH GÓC PHẢI ===== -->
<div class="contact-widget" id="contactWidget">

    <!-- Menu popup -->
    <div class="contact-widget__menu" id="contactWidgetMenu">
        <button class="contact-widget__menu-btn" id="btnOpenChat" onclick="contactWidgetOpenChat()">
            <span class="contact-widget__icon contact-widget__icon--chat">🐱</span>
            Chat với nhân viên
        </button>
        <div class="contact-widget__divider"></div>
        <button class="contact-widget__menu-btn" onclick="window.open('https://zalo.me/', '_blank')">
            <span class="contact-widget__icon contact-widget__icon--zalo">Za</span>
            Liên hệ Zalo
        </button>
    </div>

    <!-- Nút chính -->
    <button class="contact-widget__trigger" id="contactWidgetTrigger" onclick="contactWidgetToggleMenu()">
        Liên hệ
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M3 18v-6a9 9 0 0118 0v6"></path>
            <path d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"></path>
        </svg>
    </button>
</div>

<!-- Popup form chat -->
<div class="contact-chat-popup" id="contactChatPopup" role="dialog" aria-modal="true" aria-label="Chat với nhân viên tư vấn">
    <div class="contact-chat-popup__header">
        <img class="contact-chat-popup__avatar"
             src="https://api.dicebear.com/7.x/bottts/svg?seed=support"
             alt="Avatar tư vấn viên">
        <div>
            <div class="contact-chat-popup__title">Chat với nhân viên tư vấn</div>
            <div class="contact-chat-popup__subtitle">Em ở đây để hỗ trợ cho mình ạ 😊</div>
        </div>
        <button class="contact-chat-popup__close" onclick="contactWidgetCloseChat()" aria-label="Đóng">✕</button>
    </div>

    <!-- Form nhập thông tin -->
    <div class="contact-chat-popup__body" id="contactChatForm">
        <h4>Thông tin cơ bản</h4>
        <input type="text"  id="cwName"    placeholder="Nhập tên của bạn *" autocomplete="name">
        <input type="email" id="cwEmail"   placeholder="Nhập email của bạn" autocomplete="email">
        <input type="tel"   id="cwPhone"   placeholder="Nhập số điện thoại *" autocomplete="tel">

        <h4>Thông tin bổ sung</h4>
        <select id="cwGender">
            <option value="">Giới tính</option>
            <option value="male">Nam</option>
            <option value="female">Nữ</option>
            <option value="other">Khác</option>
        </select>
        <textarea id="cwMessage" rows="2" placeholder="Tin nhắn của bạn..."></textarea>

        <button class="contact-chat-popup__submit" onclick="contactWidgetSubmit()">
            ➤ Bắt đầu trò chuyện
        </button>
    </div>

    <!-- Trạng thái thành công -->
    <div class="contact-chat-popup__success" id="contactChatSuccess">
        <div class="contact-chat-popup__success-icon">✅</div>
        <h3>Gửi thành công!</h3>
        <p>Nhân viên sẽ liên hệ lại với bạn sớm nhất có thể.</p>
    </div>

    <div class="contact-chat-popup__footer">VietPhone Support</div>
</div>

<script>
(function () {
    'use strict';

    // Toggle menu popup
    window.contactWidgetToggleMenu = function () {
        var menu = document.getElementById('contactWidgetMenu');
        menu.classList.toggle('open');
    };

    // Mở popup chat, đóng menu
    window.contactWidgetOpenChat = function () {
        document.getElementById('contactWidgetMenu').classList.remove('open');
        document.getElementById('contactChatForm').style.display  = 'block';
        document.getElementById('contactChatSuccess').classList.remove('show');
        document.getElementById('contactChatPopup').classList.add('open');
    };

    // Đóng popup chat
    window.contactWidgetCloseChat = function () {
        document.getElementById('contactChatPopup').classList.remove('open');
    };

    // Gửi form
    window.contactWidgetSubmit = function () {
        var name  = document.getElementById('cwName').value.trim();
        var phone = document.getElementById('cwPhone').value.trim();

        if (!name) {
            document.getElementById('cwName').focus();
            return;
        }
        if (!phone) {
            document.getElementById('cwPhone').focus();
            return;
        }

        // Hiện trạng thái thành công
        document.getElementById('contactChatForm').style.display = 'none';
        document.getElementById('contactChatSuccess').classList.add('show');

        // Tự đóng sau 4 giây
        setTimeout(function () {
            window.contactWidgetCloseChat();
            // Reset form
            ['cwName','cwEmail','cwPhone','cwMessage'].forEach(function(id){
                document.getElementById(id).value = '';
            });
            document.getElementById('cwGender').value = '';
        }, 4000);
    };

    // Click ra ngoài để đóng menu (không đóng popup chat)
    document.addEventListener('click', function (e) {
        var widget = document.getElementById('contactWidget');
        var menu   = document.getElementById('contactWidgetMenu');
        if (widget && !widget.contains(e.target)) {
            menu.classList.remove('open');
        }
    });

    // Phím Escape đóng popup chat
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.contactWidgetCloseChat();
            document.getElementById('contactWidgetMenu').classList.remove('open');
        }
    });
})();
</script>
