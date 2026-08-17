<?php

require_once './models/Product.php';
require_once './models/Order.php';
require_once './models/Address.php';
require_once './models/Review.php';

class CheckoutController
{
    private const STANDARD_SHIPPING_FEE = 30000;
    private const EXPRESS_SHIPPING_FEE = 49000;
    private const FREE_SHIPPING_FROM = 300000;

    public function cart(): void
    {
        $cartItems = $this->getCartItems();
        $subTotal = $this->cartSubtotal($cartItems);
        $appliedCoupon = $_SESSION['applied_coupon'] ?? null;
        $discount = $appliedCoupon ? $this->calculateDiscount($appliedCoupon, $subTotal) : 0;
        $shippingFee = $cartItems ? $this->shippingFee('standard', $subTotal) : 0;
        $total = max(0, $subTotal + $shippingFee - $discount);
        $hasStockIssue = false;
        foreach ($cartItems as $item) {
            if ((int) $item['stock'] <= 0 || (int) $item['quantity'] > (int) $item['stock']) {
                $hasStockIssue = true;
                break;
            }
        }
        [$checkoutError, $checkoutSuccess] = $this->pullCheckoutMessages();
        require './views/cart.php';
    }

    public function show(): void
    {
        if (!isLoggedIn()) {
            $_SESSION['redirect_after_login'] = BASE_URL . '?act=checkout';
            $_SESSION['auth_error'] = 'Vui lòng đăng nhập để tiếp tục thanh toán.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }

        $cartItems = $this->getCartItems();
        if (!$cartItems) {
            $_SESSION['checkout_error'] = 'Giỏ hàng đang trống. Hãy chọn sản phẩm trước khi thanh toán.';
            header('Location: ' . BASE_URL . '?act=cart');
            exit;
        }

        foreach ($cartItems as $item) {
            if ((int) $item['stock'] <= 0 || (int) $item['quantity'] > (int) $item['stock']) {
                $_SESSION['checkout_error'] = 'Một sản phẩm trong giỏ không còn đủ tồn kho. Vui lòng cập nhật giỏ hàng.';
                header('Location: ' . BASE_URL . '?act=cart');
                exit;
            }
        }

        $subTotal = $this->cartSubtotal($cartItems);
        $shippingFee = $this->shippingFee('standard', $subTotal);
        $standardShippingFee = $shippingFee;
        $expressShippingFee = self::EXPRESS_SHIPPING_FEE;
        $appliedCoupon = $_SESSION['applied_coupon'] ?? null;
        if ($appliedCoupon && (float) ($appliedCoupon['min_order_value'] ?? 0) > $subTotal) {
            unset($_SESSION['applied_coupon']);
            $_SESSION['checkout_error'] = 'Giỏ hàng không còn đạt giá trị tối thiểu của mã giảm giá. Mã đã được gỡ.';
            $this->redirectToCart();
        }
        $discount = $appliedCoupon ? $this->calculateDiscount($appliedCoupon, $subTotal) : 0;
        $total = max(0, $subTotal + $shippingFee - $discount);
        $addresses = Address::getByUserId((int) $_SESSION['user_id']);
        $defaultAddress = Address::getDefaultByUserId((int) $_SESSION['user_id']);
        [$checkoutError, $checkoutSuccess] = $this->pullCheckoutMessages();
        require './views/checkout.php';
    }

    public function addToCart(): void
    {
        $this->requireValidPost('products');
        $productId = (int) ($_POST['product_id'] ?? 0);
        $variantId = (int) ($_POST['variant_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['qty'] ?? 1));

        try {
            $this->putProductInCart($productId, $variantId, $quantity);
            $_SESSION['checkout_success'] = 'Đã thêm sản phẩm vào giỏ hàng.';
        } catch (Throwable $exception) {
            $_SESSION['checkout_error'] = $exception->getMessage();
        }

        header('Location: ' . BASE_URL . '?act=cart');
        exit;
    }

    public function updateCart(): void
    {
        $this->requireValidPost('cart');
        $cartKey = trim((string) ($_POST['cart_key'] ?? ''));
        $quantity = max(0, (int) ($_POST['quantity'] ?? 0));
        $cart = $_SESSION['cart'] ?? [];

        if ($cartKey !== '' && isset($cart[$cartKey])) {
            if ($quantity <= 0) {
                unset($cart[$cartKey]);
                $_SESSION['checkout_success'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
            } else {
                $stock = (int) ($cart[$cartKey]['stock'] ?? 0);
                if ($stock > 0 && $quantity > $stock) {
                    $quantity = $stock;
                    $_SESSION['checkout_error'] = 'Số lượng đã được giới hạn theo tồn kho.';
                } else {
                    $_SESSION['checkout_success'] = 'Đã cập nhật số lượng.';
                }
                $cart[$cartKey]['quantity'] = max(1, $quantity);
            }
        }

        $_SESSION['cart'] = $cart;
        header('Location: ' . BASE_URL . '?act=cart');
        exit;
    }

    public function removeCartItem(): void
    {
        $this->requireValidPost('cart');
        $cartKey = trim((string) ($_POST['cart_key'] ?? ''));
        $cart = $_SESSION['cart'] ?? [];
        if ($cartKey !== '' && isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            $_SESSION['checkout_success'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
        }
        $_SESSION['cart'] = $cart;
        header('Location: ' . BASE_URL . '?act=cart');
        exit;
    }

    public function applyCoupon(): void
    {
        $this->requireValidPost('cart');
        $code = strtoupper(trim((string) ($_POST['coupon_code'] ?? '')));
        if ($code === '') {
            $_SESSION['checkout_error'] = 'Vui lòng nhập mã giảm giá.';
            $this->redirectToCart();
        }

        $conn = connectDB();
        $stmt = $conn->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        $today = date('Y-m-d');
        $error = null;

        if (!$coupon) {
            $error = 'Mã giảm giá không hợp lệ.';
        } elseif (!empty($coupon['end_date']) && $today > $coupon['end_date']) {
            $error = 'Mã giảm giá đã hết hạn.';
        } elseif (!empty($coupon['start_date']) && $today < $coupon['start_date']) {
            $error = 'Mã giảm giá chưa có hiệu lực.';
        } elseif ((int) $coupon['quantity'] > 0 && (int) $coupon['used'] >= (int) $coupon['quantity']) {
            $error = 'Mã giảm giá đã hết lượt sử dụng.';
        }

        $subTotal = $this->cartSubtotal($this->getCartItems());
        if (!$error && (float) $coupon['min_order_value'] > 0 && $subTotal < (float) $coupon['min_order_value']) {
            $error = 'Đơn hàng tối thiểu ' . formatVnd($coupon['min_order_value']) . ' để sử dụng mã này.';
        }

        if ($error) {
            $_SESSION['checkout_error'] = $error;
        } else {
            $_SESSION['applied_coupon'] = $coupon;
            $_SESSION['checkout_success'] = 'Áp dụng mã ' . $coupon['code'] . ' thành công.';
        }
        $this->redirectToCart();
    }

    public function removeCoupon(): void
    {
        $this->requireValidPost('cart');
        unset($_SESSION['applied_coupon']);
        $_SESSION['checkout_success'] = 'Đã hủy mã giảm giá.';
        $this->redirectToCart();
    }

    public function placeOrder(): void
    {
        $this->requireValidPost('checkout');
        if (!isLoggedIn()) {
            $_SESSION['auth_error'] = 'Vui lòng đăng nhập để đặt hàng.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }

        $cartItems = $this->getCartItems();
        $receiverName = trim((string) ($_POST['receiver_name'] ?? ''));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? '')));
        $address = trim((string) ($_POST['address'] ?? ''));
        $ward = trim((string) ($_POST['ward'] ?? ''));
        $district = trim((string) ($_POST['district'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? 'cod'));
        $shippingMethod = trim((string) ($_POST['shipping_method'] ?? 'standard'));
        $addressType = trim((string) ($_POST['address_type'] ?? 'home'));

        if (!$cartItems) {
            $_SESSION['checkout_error'] = 'Giỏ hàng đang trống.';
            $this->redirectToCart();
        }
        if (mb_strlen($receiverName) < 2 || mb_strlen($receiverName) > 100 || !preg_match('/^0\d{9}$/', $phone)) {
            $_SESSION['checkout_error'] = 'Vui lòng nhập đúng tên người nhận và số điện thoại 10 chữ số.';
            $this->redirectToCheckout();
        }
        if ($address === '' || $ward === '' || $district === '' || $city === '') {
            $_SESSION['checkout_error'] = 'Vui lòng điền đầy đủ địa chỉ nhận hàng.';
            $this->redirectToCheckout();
        }
        if (!in_array($paymentMethod, ['cod', 'bank_transfer'], true)) {
            $_SESSION['checkout_error'] = 'Phương thức thanh toán không hợp lệ.';
            $this->redirectToCheckout();
        }
        if (!in_array($shippingMethod, ['standard', 'express'], true)) {
            $_SESSION['checkout_error'] = 'Phương thức giao hàng không hợp lệ.';
            $this->redirectToCheckout();
        }

        $subTotal = $this->cartSubtotal($cartItems);
        $shippingFee = $this->shippingFee($shippingMethod, $subTotal);
        $appliedCoupon = $_SESSION['applied_coupon'] ?? null;
        if ($appliedCoupon && (float) ($appliedCoupon['min_order_value'] ?? 0) > $subTotal) {
            unset($_SESSION['applied_coupon']);
            $_SESSION['checkout_error'] = 'Đơn hàng không còn đủ điều kiện áp dụng mã giảm giá.';
            $this->redirectToCart();
        }
        $discount = $appliedCoupon ? $this->calculateDiscount($appliedCoupon, $subTotal) : 0;
        $total = max(0, $subTotal + $shippingFee - $discount);
        $fullAddress = implode(', ', array_filter([$address, $ward, $district, $city]));
        $fullAddress .= ' [' . $this->formatAddressType($addressType) . ']';

        try {
            $orderId = Order::createFromCart((int) $_SESSION['user_id'], [
                'sub_total' => $subTotal,
                'shipping_fee' => $shippingFee,
                'discount' => $discount,
                'total_price' => $total,
                'receiver_name' => $receiverName,
                'phone' => $phone,
                'address' => $fullAddress,
                'note' => mb_substr($note, 0, 1000),
                'payment_method' => $paymentMethod,
            ], $cartItems, $appliedCoupon);
        } catch (Throwable $exception) {
            $_SESSION['checkout_error'] = $exception->getMessage();
            $this->redirectToCheckout();
        }

        if (!empty($_POST['save_address'])) {
            try {
                Address::save((int) $_SESSION['user_id'], [
                    'id' => 0,
                    'receiver_name' => $receiverName,
                    'phone' => $phone,
                    'address' => $address,
                    'ward' => $ward,
                    'district' => $district,
                    'city' => $city,
                    'is_default' => !empty($_POST['set_default_address']),
                ]);
            } catch (Throwable $ignored) {
                // Đơn hàng đã được tạo an toàn; lỗi lưu sổ địa chỉ không làm mất đơn.
            }
        }

        unset($_SESSION['cart'], $_SESSION['applied_coupon']);
        $_SESSION['checkout_success'] = 'Đặt hàng thành công. Mã đơn hàng #' . $orderId;
        $_SESSION['last_order'] = [
            'id' => $orderId,
            'total' => $total,
            'shipping_fee' => $shippingFee,
            'receiver_name' => $receiverName,
            'address' => $fullAddress,
            'payment_method' => $paymentMethod,
            'items' => $cartItems,
        ];
        header('Location: ' . BASE_URL . '?act=order-success');
        exit;
    }

    public function orderSuccess(): void
    {
        if (!isLoggedIn()) {
            $_SESSION['auth_error'] = 'Vui lòng đăng nhập để xem kết quả đặt hàng.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }

        $lastOrder = $_SESSION['last_order'] ?? null;
        if (!is_array($lastOrder) || empty($lastOrder['id'])) {
            setFlashMessage('orders', 'info', 'Đơn hàng của bạn đã được lưu. Bạn có thể xem trong mục Đơn hàng của tôi.');
            header('Location: ' . BASE_URL . '?act=my-orders');
            exit;
        }

        $successMsg = (string) ($_SESSION['checkout_success'] ?? 'Đặt hàng thành công!');
        unset($_SESSION['checkout_success'], $_SESSION['last_order']);
        $checkoutStep = 3;
        require './views/order-success.php';
    }

    public function myOrders(): void
    {
        $this->requireLoginForOrders();
        $allowedStatuses = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
        $status = trim((string) ($_GET['status'] ?? ''));
        $status = in_array($status, $allowedStatuses, true) ? $status : null;
        $orders = Order::getByUserId((int) $_SESSION['user_id'], $status);
        foreach ($orders as &$order) {
            $order['items'] = Order::getItemsByOrderId((int) $order['id']);
        }
        unset($order);
        $orderFlash = pullFlashMessage('orders');
        require './views/my-orders.php';
    }

    public function orderDetail(): void
    {
        $this->requireLoginForOrders();
        $orderId = (int) ($_GET['id'] ?? 0);
        $order = $orderId > 0 ? Order::getByIdAndUserId($orderId, (int) $_SESSION['user_id']) : false;
        if (!$order) {
            setFlashMessage('orders', 'error', 'Không tìm thấy đơn hàng.');
            header('Location: ' . BASE_URL . '?act=my-orders');
            exit;
        }
        $order['items'] = Order::getItemsByOrderId($orderId);
        require './views/order-detail.php';
    }

    public function cancelOrder(): void
    {
        $this->requireValidPost('my-orders');
        $this->requireLoginForOrders();
        $orderId = (int) ($_POST['order_id'] ?? 0);
        if ($orderId > 0 && Order::cancelByUserId($orderId, (int) $_SESSION['user_id'])) {
            setFlashMessage('orders', 'success', 'Đơn hàng #' . $orderId . ' đã được hủy.');
        } else {
            setFlashMessage('orders', 'error', 'Chỉ có thể hủy đơn hàng đang chờ xác nhận.');
        }
        header('Location: ' . BASE_URL . '?act=my-orders');
        exit;
    }

    public function confirmDelivery(): void
    {
        $this->requireValidPost('my-orders');
        $this->requireLoginForOrders();
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $order = $orderId > 0 ? Order::getByIdAndUserId($orderId, (int) $_SESSION['user_id']) : false;

        if (!$order || !in_array(($order['status'] ?? ''), ['shipping', 'delivered'], true)) {
            setFlashMessage('orders', 'error', 'Chỉ có thể xác nhận đơn hàng đang giao hoặc đã giao.');
            header('Location: ' . BASE_URL . '?act=my-orders');
            exit;
        }

        Order::updateStatus($orderId, 'completed');
        setFlashMessage('orders', 'success', 'Cảm ơn bạn! Đơn hàng #' . $orderId . ' đã giao thành công. Hãy để lại đánh giá của bạn nhé.');
        header('Location: ' . BASE_URL . '?act=review-form&id=' . $orderId);
        exit;
    }

    public function reviewForm(): void
    {
        $this->requireLoginForOrders();
        $orderId = (int) ($_GET['id'] ?? 0);
        $order = $orderId > 0 ? Order::getByIdAndUserId($orderId, (int) $_SESSION['user_id']) : false;

        if (!$order || ($order['status'] ?? '') !== 'completed') {
            setFlashMessage('orders', 'error', 'Chỉ có thể đánh giá đơn hàng đã giao thành công.');
            header('Location: ' . BASE_URL . '?act=my-orders');
            exit;
        }

        $order['items'] = Order::getItemsByOrderId($orderId);
        $existingReviews = Review::getByOrderAndUser($orderId, (int) $_SESSION['user_id']);
        $reviewFlash = pullFlashMessage('reviews');
        require './views/review-form.php';
    }

    public function submitReview(): void
    {
        $this->requireValidPost('my-orders');
        $this->requireLoginForOrders();

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $order = $orderId > 0 ? Order::getByIdAndUserId($orderId, (int) $_SESSION['user_id']) : false;

        if (!$order || ($order['status'] ?? '') !== 'completed') {
            setFlashMessage('orders', 'error', 'Chỉ có thể đánh giá đơn hàng đã giao thành công.');
            header('Location: ' . BASE_URL . '?act=my-orders');
            exit;
        }

        $items = Order::getItemsByOrderId($orderId);
        $userId = (int) $_SESSION['user_id'];
        $reviewCount = 0;

        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $ratingKey = 'rating_' . $productId;
            $commentKey = 'comment_' . $productId;

            if (!isset($_POST[$ratingKey])) {
                continue;
            }

            $rating = (int) ($_POST[$ratingKey] ?? 5);
            $comment = trim((string) ($_POST[$commentKey] ?? ''));
            $comment = mb_substr($comment, 0, 1000);

            if ($rating < 1 || $rating > 5) {
                continue;
            }

            if (!Review::hasReviewed($orderId, $productId, $userId)) {
                Review::create($orderId, $productId, $userId, $rating, $comment);
                $reviewCount++;
            }
        }

        if ($reviewCount > 0) {
            setFlashMessage('reviews', 'success', 'Cảm ơn bạn đã đánh giá! Đã gửi ' . $reviewCount . ' đánh giá.');
        } else {
            setFlashMessage('reviews', 'info', 'Bạn đã đánh giá tất cả sản phẩm trong đơn hàng này rồi.');
        }

        header('Location: ' . BASE_URL . '?act=review-form&id=' . $orderId);
        exit;
    }

    private function putProductInCart(int $productId, int $variantId, int $quantity): void
    {
        $product = $productId > 0 ? Product::getById($productId) : false;
        if (!$product || empty($product['is_active'])) {
            throw new InvalidArgumentException('Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.');
        }

        $allVariants = Product::getVariants($productId);
        $variant = null;
        if ($allVariants) {
            $variant = $variantId > 0 ? Product::getVariantById($variantId, $productId) : false;
            if (!$variant) {
                throw new InvalidArgumentException('Vui lòng chọn đúng màu và dung lượng.');
            }
        }

        $availableStock = (int) ($variant['stock'] ?? $product['stock'] ?? 0);
        if ($availableStock <= 0) {
            throw new InvalidArgumentException('Sản phẩm đã hết hàng.');
        }

        $cart = $_SESSION['cart'] ?? [];
        $cartKey = $this->cartKey($productId, (int) ($variant['id'] ?? 0));
        $newQuantity = (int) ($cart[$cartKey]['quantity'] ?? 0) + $quantity;
        if ($newQuantity > $availableStock) {
            throw new InvalidArgumentException('Tổng số lượng trong giỏ vượt quá tồn kho hiện có.');
        }

        $cart[$cartKey] = [
            'cart_key' => $cartKey,
            'product_id' => (int) $product['id'],
            'variant_id' => (int) ($variant['id'] ?? 0),
            'name' => $product['name'],
            'slug' => $product['slug'],
            'thumbnail' => $product['thumbnail'],
            'color' => $variant['color'] ?? null,
            'storage' => $variant['storage'] ?? null,
            'sku' => $variant['sku'] ?? null,
            'price' => (float) ($variant['price'] ?? (!empty($product['sale_price']) ? $product['sale_price'] : $product['price'])),
            'stock' => $availableStock,
            'quantity' => $newQuantity,
        ];
        $_SESSION['cart'] = $cart;
    }

    private function getCartItems(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            return [];
        }

        $items = [];
        $freshCart = [];
        foreach ($cart as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $variantId = (int) ($item['variant_id'] ?? 0);
            $product = $productId > 0 ? Product::getById($productId) : false;
            if (!$product || empty($product['is_active'])) {
                continue;
            }

            $allVariants = Product::getVariants($productId);
            $variant = $variantId > 0 ? Product::getVariantById($variantId, $productId) : false;
            if ($allVariants && !$variant) {
                continue;
            }

            $cartKey = $this->cartKey($productId, (int) ($variant['id'] ?? 0));
            $stock = (int) ($variant['stock'] ?? $product['stock'] ?? 0);
            $fresh = [
                'cart_key' => $cartKey,
                'product_id' => $productId,
                'variant_id' => (int) ($variant['id'] ?? 0),
                'name' => $product['name'],
                'slug' => $product['slug'],
                'thumbnail' => $product['thumbnail'],
                'color' => $variant['color'] ?? null,
                'storage' => $variant['storage'] ?? null,
                'sku' => $variant['sku'] ?? null,
                'price' => (float) ($variant['price'] ?? (!empty($product['sale_price']) ? $product['sale_price'] : $product['price'])),
                'stock' => $stock,
                'quantity' => min(max(1, (int) ($item['quantity'] ?? 1)), max(1, $stock)),
            ];
            $freshCart[$cartKey] = $fresh;
            $items[] = $fresh;
        }
        $_SESSION['cart'] = $freshCart;
        return $items;
    }

    private function cartSubtotal(array $items): float
    {
        return array_reduce($items, static function (float $total, array $item): float {
            return $total + ((float) $item['price'] * (int) $item['quantity']);
        }, 0.0);
    }

    private function calculateDiscount(array $coupon, float $subTotal): float
    {
        $discount = ($coupon['type'] ?? '') === 'percent'
            ? $subTotal * ((float) $coupon['value'] / 100)
            : (float) $coupon['value'];
        if (!empty($coupon['max_discount'])) {
            $discount = min($discount, (float) $coupon['max_discount']);
        }
        return max(0, min($discount, $subTotal));
    }

    private function shippingFee(string $method, float $subTotal): float
    {
        if ($method === 'express') {
            return self::EXPRESS_SHIPPING_FEE;
        }
        return $subTotal >= self::FREE_SHIPPING_FROM ? 0 : self::STANDARD_SHIPPING_FEE;
    }

    private function formatAddressType(string $type): string
    {
        return match ($type) {
            'work' => 'Công ty',
            'other' => 'Khác',
            default => 'Nhà riêng',
        };
    }

    private function cartKey(int $productId, int $variantId): string
    {
        return $productId . ':' . ($variantId > 0 ? $variantId : 'base');
    }

    private function requireValidPost(string $fallbackAct): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . BASE_URL . '?act=' . urlencode($fallbackAct));
            exit;
        }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            $_SESSION['checkout_error'] = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
            header('Location: ' . BASE_URL . '?act=' . urlencode($fallbackAct));
            exit;
        }
    }

    private function requireLoginForOrders(): void
    {
        if (!isLoggedIn()) {
            $_SESSION['auth_error'] = 'Vui lòng đăng nhập để xem đơn hàng.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }
    }

    private function pullCheckoutMessages(): array
    {
        $error = $_SESSION['checkout_error'] ?? null;
        $success = $_SESSION['checkout_success'] ?? null;
        unset($_SESSION['checkout_error'], $_SESSION['checkout_success']);
        return [$error, $success];
    }

    private function redirectToCart(): void
    {
        header('Location: ' . BASE_URL . '?act=cart');
        exit;
    }

    private function redirectToCheckout(): void
    {
        header('Location: ' . BASE_URL . '?act=checkout');
        exit;
    }
}
