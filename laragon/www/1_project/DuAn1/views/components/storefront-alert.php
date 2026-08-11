<?php
if (empty($alertMessage)) {
    return;
}

$alertType = in_array($alertType ?? 'info', ['success', 'error', 'info'], true) ? $alertType : 'info';
$alertRole = $alertType === 'error' ? 'alert' : 'status';
?>
<div class="storefront-notice <?= e($alertType) ?>" role="<?= e($alertRole) ?>"><?= e($alertMessage) ?></div>
