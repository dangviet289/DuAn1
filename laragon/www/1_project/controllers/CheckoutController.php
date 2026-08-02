<?php

require_once './models/Product.php';
require_once './models/Order.php';

class CheckoutController
{
    public function show()
    {
        $cartItems = $this->getCartItems();

        if (!$cartItems) {
            $productId = (int) ($_GET['product_id'] ?? 0);
            $variantId = (int) ($_GET['variant_id'] ?? 0);
            if ($productId > 0) {
                try {
                    $this->putProductInCart($productId, $variantId, max(1, (int) ($_GET['qty'] ?? 1)));
                    $cartItems = $this->getCartItems();
                } catch (Throwable $exception) {
                    $_SESSION['checkout_error'] = $exception->getMessage();
                }
            }
        }

        if (!$cartItems) {
            $_SESSION['checkout_error'] = 'Giỏ hàng đang trống.';
            header('Location: ' . BASE_URL . '?act=products');
            exit;
        }

        $subTotal = $this->cartSubtotal($cartItems);
        $shippingFee = 30000;
        $discount = 0;
        $appliedCoupon = $_SESSION['applied_coupon'] ?? null;
        if ($appliedCoupon) {
            $discount = $this->calculateDiscount($appliedCoupon, $subTotal);
        }
        $total = $subTotal + $shippingFee - $discount;

        $userName = $_SESSION['username'] ?? '';
        $userPhone = $_SESSION['phone'] ?? '';
        $userAddress = $_SESSION['address'] ?? '';

        require_once './views/checkout.php';
    }

    public function addToCart()
    {
        $source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
        $productId = (int) ($source['product_id'] ?? 0);
        $variantId = (int) ($source['variant_id'] ?? 0);
        $quantity = max(1, (int) ($source['qty'] ?? 1));

        try {
            $this->putProductInCart($productId, $variantId, $quantity);
            $_SESSION['checkout_success'] = 'Đã thêm đúng phiên bản sản phẩm vào giỏ hàng.';
        } catch (Throwable $exception) {
            $_SESSION['checkout_error'] = $exception->getMessage();
        }

        header('Location: ' . BASE_URL . '?act=checkout');
        exit;
    }

    private function putProductInCart(int $productId, int $variantId, int $quantity): void
    {
        $product = $productId > 0 ? Product::getById($productId) : false;
        if (!$product) {
            throw new InvalidArgumentException('Sản phẩm không tồn tại.');
        }

        $allVariants = Product::getVariants($productId);
        $variant = null;
        if ($allVariants) {
            $variant = $variantId > 0 ? Product::getVariantById($variantId, $productId) : false;
            if (!$variant) {
                throw new InvalidArgumentException('Vui lòng chọn đúng màu và dung lượng.');
            }
            if ((int) $variant['stock'] <= 0) {
                throw new InvalidArgumentException('Phiên bản đã chọn đang hết hàng.');
            }
            if ($quantity > (int) $variant['stock']) {
                throw new InvalidArgumentException('Số lượng vượt quá tồn kho của phiên bản đã chọn.');
            }
        } elseif ((int) ($product['stock'] ?? 0) > 0 && $quantity > (int) $product['stock']) {
            throw new InvalidArgumentException('Số lượng vượt quá tồn kho.');
        }

        $cart = $_SESSION['cart'] ?? [];
        $cartKey = $this->cartKey($productId, (int) ($variant['id'] ?? 0));
        $currentQuantity = (int) ($cart[$cartKey]['quantity'] ?? 0);
        $newQuantity = $currentQuantity + $quantity;
        $availableStock = $variant ? (int) $variant['stock'] : (int) ($product['stock'] ?? 0);
        if ($availableStock > 0 && $newQuantity > $availableStock) {
            throw new InvalidArgumentException('Tổng số lượng trong giỏ vượt quá tồn kho hiện có.');
        }

        $cart[$cartKey] = [
            'cart_key' => $cartKey,
            'product_id' => (int) $product['id'],
            'variant_id' => (int) ($variant['id'] ?? 0),
            'name' => $product['name'],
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

    public function updateCart()
    {
        $cartKey = trim((string) ($_POST['cart_key'] ?? ''));
        $quantity = max(0, (int) ($_POST['quantity'] ?? 0));
        $cart = $_SESSION['cart'] ?? [];

        if ($cartKey !== '' && isset($cart[$cartKey])) {
            if ($quantity <= 0) {
                unset($cart[$cartKey]);
            } else {
                $stock = (int) ($cart[$cartKey]['stock'] ?? 0);
                if ($stock > 0 && $quantity > $stock) {
                    $quantity = $stock;
                    $_SESSION['checkout_error'] = 'Số lượng đã được giới hạn theo tồn kho.';
                }
                $cart[$cartKey]['quantity'] = max(1, $quantity);
            }
        }

        $_SESSION['cart'] = $cart;
        header('Location: ' . BASE_URL . '?act=checkout');
        exit;
    }

    public function removeCartItem()
    {
        $cartKey = trim((string) ($_GET['cart_key'] ?? ''));
        $cart = $_SESSION['cart'] ?? [];
        if ($cartKey !== '') {
            unset($cart[$cartKey]);
        }
        $_SESSION['cart'] = $cart;
        header('Location: ' . BASE_URL . '?act=checkout');
        exit;
    }

    public function myOrders()
    {
        if (!isLoggedIn()) {
            $_SESSION['checkout_error'] = 'Vui lòng đăng nhập để xem đơn hàng.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }

        $orders = Order::getByUserId((int) $_SESSION['user_id']);
        foreach ($orders as &$order) {
            $order['items'] = Order::getItemsByOrderId((int) $order['id']);
        }
        unset($order);
        require_once './views/my-orders.php';
    }

    public function orderDetail()
    {
        if (!isLoggedIn()) {
            $_SESSION['checkout_error'] = 'Vui lòng đăng nhập để xem đơn hàng.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }

        $orderId = (int) ($_GET['id'] ?? 0);
        $order = $orderId > 0 ? Order::getByIdAndUserId($orderId, (int) $_SESSION['user_id']) : false;
        if (!$order) {
            $_SESSION['checkout_error'] = 'Không tìm thấy đơn hàng.';
            header('Location: ' . BASE_URL . '?act=my-orders');
            exit;
        }

        $order['items'] = Order::getItemsByOrderId($orderId);
        require_once './views/order-detail.php';
    }

    public function placeOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?act=checkout');
            exit;
        }
        if (!isLoggedIn()) {
            $_SESSION['checkout_error'] = 'Vui lòng đăng nhập để đặt hàng.';
            header('Location: ' . BASE_URL . '?act=login');
            exit;
        }

        $cartItems = $this->getCartItems();
        $receiverName = trim((string) ($_POST['receiver_name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? 'cod'));
        $shippingMethod = trim((string) ($_POST['shipping_method'] ?? 'standard'));
        $addressType = trim((string) ($_POST['address_type'] ?? 'home'));

        if (!$cartItems || $receiverName === '' || $phone === '' || $address === '') {
            $_SESSION['checkout_error'] = 'Vui lòng điền đầy đủ thông tin nhận hàng.';
            header('Location: ' . BASE_URL . '?act=checkout');
            exit;
        }

        foreach ($cartItems as $item) {
            if ((int) $item['stock'] <= 0 || (int) $item['quantity'] > (int) $item['stock']) {
                $_SESSION['checkout_error'] = 'Phiên bản ' . $item['name'] . ' (' . trim(($item['color'] ?? '') . ' ' . ($item['storage'] ?? '')) . ') không đủ tồn kho.';
                header('Location: ' . BASE_URL . '?act=checkout');
                exit;
            }
        }

        $subTotal = $this->cartSubtotal($cartItems);
        $shippingFee = $shippingMethod === 'fast' ? 49000 : 30000;
        $appliedCoupon = $_SESSION['applied_coupon'] ?? null;
        $discount = $appliedCoupon ? $this->calculateDiscount($appliedCoupon, $subTotal) : 0;
        $couponId = (int) ($appliedCoupon['id'] ?? 0);
        $total = $subTotal + $shippingFee - $discount;

        $orderId = Order::createOrder((int) $_SESSION['user_id'], [
            'sub_total' => $subTotal,
            'shipping_fee' => $shippingFee,
            'discount' => $discount,
            'total_price' => $total,
            'receiver_name' => $receiverName,
            'phone' => $phone,
            'address' => $address . ' [' . $this->formatAddressType($addressType) . ']',
            'note' => $note,
            'payment_method' => $paymentMethod,
        ]);

        if (!$orderId) {
            $_SESSION['checkout_error'] = 'Đặt hàng không thành công. Vui lòng thử lại.';
            header('Location: ' . BASE_URL . '?act=checkout');
            exit;
        }

        foreach ($cartItems as $item) {
            $product = Product::getById((int) $item['product_id']);
            Order::createOrderItem($orderId, $product, [
                'variant_id' => (int) ($item['variant_id'] ?? 0) ?: null,
                'color' => $item['color'] ?? null,
                'storage' => $item['storage'] ?? null,
                'quantity' => (int) $item['quantity'],
                'price' => (float) $item['price'],
            ]);
            if (!empty($item['variant_id'])) {
                Product::decreaseVariantStock((int) $item['variant_id'], (int) $item['quantity']);
            }
        }

        if ($couponId > 0) {
            $conn = connectDB();
            $stmt = $conn->prepare('UPDATE coupons SET used = used + 1 WHERE id = ?');
            $stmt->execute([$couponId]);
        }

        unset($_SESSION['cart'], $_SESSION['applied_coupon']);
        $_SESSION['checkout_success'] = 'Đặt hàng thành công. Mã đơn hàng #' . $orderId;
        $_SESSION['last_order'] = [
            'id' => $orderId, 'total' => $total, 'shipping_fee' => $shippingFee,
            'receiver_name' => $receiverName,
            'address' => $address . ' [' . $this->formatAddressType($addressType) . ']',
            'payment_method' => $paymentMethod, 'items' => $cartItems,
        ];
        header('Location: ' . BASE_URL . '?act=order-success');
        exit;
    }

    private function getCartItems(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) return [];

        $items = [];
        $freshCart = [];
        foreach ($cart as $oldKey => $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $variantId = (int) ($item['variant_id'] ?? 0);
            $product = $productId > 0 ? Product::getById($productId) : false;
            if (!$product) continue;

            $variant = $variantId > 0 ? Product::getVariantById($variantId, $productId) : false;
            $allVariants = Product::getVariants($productId);
            if ($allVariants && !$variant) continue;

            $cartKey = $this->cartKey($productId, (int) ($variant['id'] ?? 0));
            $fresh = [
                'cart_key' => $cartKey,
                'product_id' => $productId,
                'variant_id' => (int) ($variant['id'] ?? 0),
                'name' => $product['name'],
                'thumbnail' => $product['thumbnail'],
                'color' => $variant['color'] ?? null,
                'storage' => $variant['storage'] ?? null,
                'sku' => $variant['sku'] ?? null,
                'price' => (float) ($variant['price'] ?? (!empty($product['sale_price']) ? $product['sale_price'] : $product['price'])),
                'stock' => (int) ($variant['stock'] ?? $product['stock'] ?? 0),
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
            ];
            $freshCart[$cartKey] = $fresh;
            $items[] = $fresh;
        }
        $_SESSION['cart'] = $freshCart;
        return $items;
    }

    private function cartKey(int $productId, int $variantId): string
    {
        return $productId . ':' . ($variantId > 0 ? $variantId : 'base');
    }

    private function cartSubtotal(array $items): float
    {
        $total = 0;
        foreach ($items as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }
        return $total;
    }

    private function formatAddressType(string $type): string
    {
        return match ($type) { 'work' => 'Công ty', 'other' => 'Khác', default => 'Nhà' };
    }

    public function applyCoupon()
    {
        $code = strtoupper(trim((string) ($_POST['coupon_code'] ?? '')));
        if ($code === '') {
            $_SESSION['checkout_error'] = 'Vui lòng nhập mã giảm giá.';
            header('Location: ' . BASE_URL . '?act=checkout');
            exit;
        }

        $conn = connectDB();
        $stmt = $conn->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        $today = date('Y-m-d');

        if (!$coupon) $error = 'Mã giảm giá không hợp lệ.';
        elseif (!empty($coupon['end_date']) && $today > $coupon['end_date']) $error = 'Mã giảm giá đã hết hạn.';
        elseif (!empty($coupon['start_date']) && $today < $coupon['start_date']) $error = 'Mã giảm giá chưa có hiệu lực.';
        elseif ((int) $coupon['quantity'] > 0 && (int) $coupon['used'] >= (int) $coupon['quantity']) $error = 'Mã giảm giá đã hết lượt sử dụng.';
        else $error = null;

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
        header('Location: ' . BASE_URL . '?act=checkout');
        exit;
    }

    public function removeCoupon()
    {
        unset($_SESSION['applied_coupon']);
        $_SESSION['checkout_success'] = 'Đã hủy mã giảm giá.';
        header('Location: ' . BASE_URL . '?act=checkout');
        exit;
    }

    private function calculateDiscount(array $coupon, float $subTotal): float
    {
        if (($coupon['type'] ?? '') === 'percent') {
            $discount = $subTotal * ((float) $coupon['value'] / 100);
            if (!empty($coupon['max_discount'])) $discount = min($discount, (float) $coupon['max_discount']);
        } else {
            $discount = (float) ($coupon['value'] ?? 0);
        }
        return min($discount, $subTotal);
    }
}
