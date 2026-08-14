<?php
$accessFlash = pullFlashMessage('access');
if ($accessFlash) : ?>
    <div class="alert alert-danger"><?= e($accessFlash['message'] ?? 'Bạn không có quyền truy cập.') ?></div>
<?php endif; ?>
