<?php
$checkoutStep = max(1, min(3, (int) ($checkoutStep ?? 1)));
$steps = [
    1 => ['label' => 'Giỏ hàng', 'url' => BASE_URL . '?act=cart'],
    2 => ['label' => 'Thanh toán', 'url' => BASE_URL . '?act=checkout'],
    3 => ['label' => 'Hoàn tất', 'url' => ''],
];
?>
<nav class="checkout-steps" aria-label="Tiến trình mua hàng">
    <?php foreach ($steps as $stepNumber => $step) :
        $isActive = $checkoutStep === $stepNumber;
        $isDone = $checkoutStep > $stepNumber;
        $classNames = 'checkout-step';
        if ($isActive) {
            $classNames .= ' is-active';
        }
        if ($isDone) {
            $classNames .= ' is-done';
        }
        if ($stepNumber === 3 && !$isActive) {
            $classNames .= ' is-disabled';
        }
        $labelPrefix = $isDone ? '✓' : (string) $stepNumber;
    ?>
        <?php if ($step['url'] !== '' && ($isDone || ($stepNumber === 1 && !$isActive))) : ?>
            <a class="<?= $classNames ?>" href="<?= e($step['url']) ?>">
                <span class="checkout-step__number"><?= e($labelPrefix) ?></span>
                <span><?= e($step['label']) ?></span>
            </a>
        <?php else : ?>
            <div class="<?= $classNames ?>" aria-current="<?= $isActive ? 'step' : 'false' ?>">
                <span class="checkout-step__number"><?= e($labelPrefix) ?></span>
                <span><?= e($step['label']) ?></span>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
