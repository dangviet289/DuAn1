<?php

// Forward admin requests to the main index without losing POST data.
$act = $_REQUEST['act'] ?? 'product-list';
$_GET['act'] = $act;

if (isset($_REQUEST['product_id'])) {
    $_GET['product_id'] = $_REQUEST['product_id'];
}

chdir(__DIR__ . '/..');
require_once 'index.php';
