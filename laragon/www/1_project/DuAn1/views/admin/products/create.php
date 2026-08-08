<?php
$formMode = 'create';
$pageTitle = 'Admin - Thêm sản phẩm mới';
$formAction = BASE_URL_ADMIN . '?act=product-store';
$product = $product ?? [];
require './views/admin/products/form.php';
