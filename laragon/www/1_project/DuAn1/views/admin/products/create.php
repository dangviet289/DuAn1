<?php
$formMode = $formMode ?? 'create';
$pageTitle = $pageTitle ?? 'Thêm sản phẩm mới';
$formAction = $formAction ?? BASE_URL_ADMIN . '?act=product-store';
$product = $product ?? [];
adminView('products/form.php');
