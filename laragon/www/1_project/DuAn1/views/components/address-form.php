<?php
$editingAddress = is_array($addressItem ?? null) ? $addressItem : [];
?>
<form method="post" action="<?= BASE_URL ?>?act=address-save" class="address-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="address_id" value="<?= (int) ($editingAddress['id'] ?? 0) ?>">
    <label><span>Người nhận</span><input name="receiver_name" value="<?= e($editingAddress['receiver_name'] ?? ($user['full_name'] ?? '')) ?>" required autocomplete="name"></label>
    <label><span>Số điện thoại</span><input type="tel" name="phone" value="<?= e($editingAddress['phone'] ?? ($user['phone'] ?? '')) ?>" required inputmode="numeric" autocomplete="tel"></label>
    <label class="full"><span>Số nhà, tên đường</span><input name="address" value="<?= e($editingAddress['address'] ?? '') ?>" required autocomplete="address-line1"></label>
    <label><span>Phường / Xã</span><input name="ward" value="<?= e($editingAddress['ward'] ?? '') ?>" required autocomplete="address-line2"></label>
    <label><span>Quận / Huyện</span><input name="district" value="<?= e($editingAddress['district'] ?? '') ?>" required></label>
    <label class="full"><span>Tỉnh / Thành phố</span><input name="city" value="<?= e($editingAddress['city'] ?? '') ?>" required autocomplete="address-level1"></label>
    <label class="check-label full"><input type="checkbox" name="is_default" value="1" <?= !empty($editingAddress['is_default']) ? 'checked' : '' ?>><span>Đặt làm địa chỉ mặc định</span></label>
    <div class="form-actions full"><button class="primary-button" type="submit"><?= $editingAddress ? 'Cập nhật địa chỉ' : 'Lưu địa chỉ' ?></button></div>
</form>
